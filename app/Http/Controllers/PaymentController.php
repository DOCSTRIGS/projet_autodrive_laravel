<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function create(Reservation $reservation)
    {
        return view('payments.create', compact('reservation'));
    }

    public function store(Request $request, Reservation $reservation)
    {
        $data = $request->validate([
            'payment_method' => 'required|in:card,moov,yass',
        ]);

        // SIMULATION : on marque payé sans appeler de vraie API
        $reservation->payment_method = $data['payment_method'];
        $reservation->payment_status = 'paid';
        $reservation->save();

        return redirect()->route('vehicles.index')
            ->with('success', 'Paiement simulé avec succès. Votre réservation est confirmée.');
    }
}
