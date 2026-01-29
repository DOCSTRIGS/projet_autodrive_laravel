<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Support\Facades\Mail;
use App\Mail\ReservationCreated;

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

        // Générer le PDF du reçu
        try {
            $pdf = PDF::loadView('receipts.pdf', compact('reservation'))
                ->setPaper('a4', 'portrait')
                ->output();

            // Envoyer le mail avec le PDF en pièce jointe
            Mail::to($reservation->email)->send(
                (new ReservationCreated($reservation))
                    ->attachData($pdf, "recu_{$reservation->id}.pdf", ['mime' => 'application/pdf'])
            );

            // Forcer le téléchargement du PDF immédiatement
            return response($pdf, 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => "attachment; filename=\"recu_{$reservation->id}.pdf\"",
            ]);
        } catch (\Exception $e) {
            // En cas d'erreur PDF / mail, rediriger avec message d'erreur
            return redirect()->route('vehicles.index')
                ->with('error', 'Le paiement a été simulé mais l’envoi du reçu a échoué.');
        }
    }
}
