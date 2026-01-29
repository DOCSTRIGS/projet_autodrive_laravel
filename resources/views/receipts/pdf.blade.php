<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Reçu de paiement - Réservation #{{ $reservation->id }}</title>
    <style>
        body { font-family: DejaVu Sans, Helvetica, Arial, sans-serif; color: #222; }
        .header { text-align: center; margin-bottom: 20px; }
        .meta { margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px; border: 1px solid #ddd; text-align: left; }
        .total { font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h2>AutoDrive</h2>
        <p>Reçu de paiement — Réservation #{{ $reservation->id }}</p>
    </div>

    <div class="meta">
        <strong>Client :</strong> {{ $reservation->full_name }}<br>
        <strong>Email :</strong> {{ $reservation->email }}<br>
        <strong>Date :</strong> {{ now()->format('d/m/Y H:i') }}
    </div>

    <table>
        <tr>
            <th>Véhicule</th>
            <td>{{ $reservation->vehicle->brand }} {{ $reservation->vehicle->model }}</td>
        </tr>
        <tr>
            <th>Période</th>
            <td>{{ \Illuminate\Support\Carbon::parse($reservation->start_date)->format('d/m/Y') }} — {{ \Illuminate\Support\Carbon::parse($reservation->end_date)->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <th>Jours</th>
            <td>{{ $reservation->days }}</td>
        </tr>
        <tr>
            <th>Prix par jour</th>
            <td>{{ number_format(\App\Support\Currency::eurToXof($reservation->vehicle->price_per_day), 0, ',', ' ') }} XOF</td>
        </tr>
                <tr>
                    <th class="total">Total payé</th>
                    <td class="total">{{ number_format(\App\Support\Currency::eurToXof($reservation->total_price), 0, ',', ' ') }} XOF</td>
                </tr>
        <tr>
            <th>Méthode de paiement</th>
            <td>{{ $reservation->payment_method ?? '-' }}</td>
        </tr>
    </table>

    <p style="margin-top:20px; font-size:0.9em; color:#666;">Merci pour votre réservation avec AutoDrive.</p>
</body>
</html>
