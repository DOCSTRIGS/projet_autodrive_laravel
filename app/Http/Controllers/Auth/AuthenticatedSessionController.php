<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        // Si une réservation est en attente dans la session, on la crée ici
        if ($request->session()->has('pending_reservation')) {
            $data = $request->session()->pull('pending_reservation'); // récupère + supprime

            $reservation = Reservation::create([
                'vehicle_id' => $data['vehicle_id'],
                'full_name'  => $data['full_name'],
                'email'      => $data['email'],
                'start_date' => $data['start_date'],
                'end_date'   => $data['end_date'],
                'status'     => 'pending',
            ]);

            return redirect()
                ->route('reservations.payment.create', $reservation)
                ->with('success', 'Votre demande de réservation a été enregistrée. Veuillez procéder au paiement.');
        }

        // Cas normal : pas de réservation en attente
        return redirect()->intended(route('vehicles.index'));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
