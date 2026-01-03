<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        // Si une réservation est en attente dans la session, on la crée ici
        if ($request->session()->has('pending_reservation')) {
            $data = $request->session()->pull('pending_reservation');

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
        return redirect(RouteServiceProvider::HOME);
    }
}
