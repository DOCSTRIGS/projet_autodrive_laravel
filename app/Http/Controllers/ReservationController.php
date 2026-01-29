<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ReservationCreated;

class ReservationController extends Controller
{
    public function update(Request $request, Reservation $reservation)
    {
        if (in_array($request->action, ['confirmed', 'cancelled'])) {
            $reservation->status = $request->action;
            $reservation->save();

            // Mettre à jour la disponibilité du véhicule
            $vehicle = $reservation->vehicle;

            if ($request->action === 'confirmed') {
                $vehicle->available = false;
            } elseif ($request->action === 'cancelled') {
                $vehicle->available = true;
            }

            $vehicle->save();
        }

        return redirect()->route('admin.reservations.index');
    }

    public function index()
    {
        $reservations = Reservation::with('vehicle')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.reservations.index', compact('reservations'));
    }

    /**
     * Affiche le tableau de bord des réservations pour le client connecté.
     */
    public function myReservations()
    {
        $user = auth()->user();

        $reservations = Reservation::with('vehicle')
            ->where('email', $user->email)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('reservations.dashboard', compact('reservations'));
    }

    public function store(Request $request, Vehicle $vehicle)
    {
        // Valider rapidement les dates même si l'utilisateur n'est pas connecté,
        // afin de pouvoir informer immédiatement si le véhicule est indisponible
        // ou déjà réservé sur l'intervalle choisi.
        $dates = $request->validate([
            'start_date' => 'required|date|after_or_equal:today',
            'end_date'   => 'required|date|after:start_date',
        ]);

        // Vérifier la disponibilité générale du véhicule avant toute redirection vers login
        if (! $vehicle->available) {
            if ($request->wantsJson() || $request->ajax() || $request->expectsJson()) {
                return response()->json([
                    'message' => 'Ce véhicule est indisponible pour le moment.'
                ], 409);
            }

            return back()
                ->withErrors([
                    'vehicle' => 'Ce véhicule est momentanément indisponible.'
                ])
                ->withInput();
        }

        // Vérifier s’il existe déjà une réservation confirmée qui chevauche les dates demandées
        $hasConflict = Reservation::where('vehicle_id', $vehicle->id)
            ->where('status', 'confirmed')
            ->where(function ($q) use ($dates) {
                $q->where('start_date', '<=', $dates['end_date'])
                  ->where('end_date', '>=', $dates['start_date']);
            })
            ->exists();

        if ($hasConflict) {
            if ($request->wantsJson() || $request->ajax() || $request->expectsJson()) {
                return response()->json([
                    'message' => 'Ce véhicule est déjà réservé sur ces dates.'
                ], 409);
            }

            return back()
                ->withErrors([
                    'dates' => 'Ce véhicule est déjà réservé sur cette période.',
                ])
                ->withInput();
        }

        // 1) Si pas connecté : on met la demande en session et on envoie vers login
        if (!auth()->check()) {
            $request->session()->put('pending_reservation', [
                'vehicle_id' => $vehicle->id,
                'full_name'  => $request->full_name,
                'email'      => $request->email,
                'start_date' => $request->start_date,
                'end_date'   => $request->end_date,
            ]);

            // If the client expects JSON (AJAX), return a JSON redirect so the frontend can handle it.
            if ($request->wantsJson() || $request->ajax() || $request->expectsJson()) {
                return response()->json([
                    'redirect' => route('login'),
                    'message' => 'Connectez-vous ou créez un compte pour finaliser votre réservation.'
                ], 401);
            }

            return redirect()
                ->route('login')
                ->with('success', 'Connectez-vous ou créez un compte pour finaliser votre réservation.');
        }

        // 2) Cas où l’utilisateur est déjà connecté : on continue comme avant
        $validated = $request->validate([
            'full_name'  => 'required|string|max:255',
            'email'      => 'required|email',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date'   => 'required|date|after:start_date',
        ]);

        // Ensure the reservation email matches the authenticated user when logged in
        if (auth()->check()) {
            $validated['email'] = auth()->user()->email;
        }

        // Création de la réservation en attente
        $validated['vehicle_id'] = $vehicle->id;
        $validated['status'] = 'pending';

        $reservation = Reservation::create($validated);

        // (Mail éventuel ici)

        // REDIRECTION vers la page de paiement simulé
        // If AJAX/JSON expected, return JSON with redirect URL (used by the client-side fetch)
        if ($request->wantsJson() || $request->ajax() || $request->expectsJson()) {
            return response()->json([
                'redirect' => route('reservations.payment.create', $reservation),
                'message' => 'Votre demande de réservation a été enregistrée. Veuillez procéder au paiement.'
            ]);
        }

        return redirect()
            ->route('reservations.payment.create', $reservation)
            ->with('success', 'Votre demande de réservation a été enregistrée. Veuillez procéder au paiement.');
    }
}
