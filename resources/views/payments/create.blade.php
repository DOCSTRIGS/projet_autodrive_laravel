@extends('layouts.site')

@section('title', 'Paiement - AutoDrive')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Paiement de la réservation #{{ $reservation->id }}</h5>
    </div>
    <div class="card-body">
        <p>Montant à payer : <strong>{{ isset($reservation->total_price) ? number_format(\App\Support\Currency::eurToXof($reservation->total_price), 0, ',', ' ') . ' XOF' : '—' }}</strong></p>

        <form method="POST" action="{{ route('reservations.payment.store', $reservation) }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Moyen de paiement</label>
                <select name="payment_method" class="form-select" required>
                    <option value="">Choisir...</option>
                    <option value="card">Carte bancaire</option>
                    <option value="moov">Moov Africa</option>
                    <option value="yass">Yass Togo</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                Simuler le paiement
            </button>
        </form>

        <p class="mt-3 text-muted small">
            Ceci est une simulation : aucun paiement réel n'est effectué.
        </p>
    </div>
</div>
@endsection
