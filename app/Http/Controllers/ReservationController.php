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

    public function store(Request $request, Vehicle $vehicle)
    {
        // 1) Si pas connecté : on met la demande en session et on envoie vers login
        if (!auth()->check()) {
            $request->session()->put('pending_reservation', [
                'vehicle_id' => $vehicle->id,
                'full_name'  => $request->full_name,
                'email'      => $request->email,
                'start_date' => $request->start_date,
                'end_date'   => $request->end_date,
            ]);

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

        // Vérifier s’il existe déjà une réservation confirmée qui chevauche
        $hasConflict = Reservation::where('vehicle_id', $vehicle->id)
            ->where('status', 'confirmed')
            ->where(function ($q) use ($validated) {
                $q->where('start_date', '<=', $validated['end_date'])
                  ->where('end_date', '>=', $validated['start_date']);
            })
            ->exists();

        if ($hasConflict) {
            return back()
                ->withErrors([
                    'dates' => 'Ce véhicule est déjà réservé sur cette période.',
                ])
                ->withInput();
        }

        // Création de la réservation en attente
        $validated['vehicle_id'] = $vehicle->id;
        $validated['status'] = 'pending';

        $reservation = Reservation::create($validated);

        // (Mail éventuel ici)

        // REDIRECTION vers la page de paiement simulé
        return redirect()
            ->route('reservations.payment.create', $reservation)
            ->with('success', 'Votre demande de réservation a été enregistrée. Veuillez procéder au paiement.');
    }
}
