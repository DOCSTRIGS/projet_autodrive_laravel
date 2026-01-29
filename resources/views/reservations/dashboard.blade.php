@extends('layouts.site')

@section('title', 'Mes réservations')

@section('content')
    <h1 class="mb-4">Mes réservations</h1>

    @if($reservations->isEmpty())
        <div class="alert alert-info">Vous n'avez aucune réservation.</div>
    @else
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Véhicule</th>
                        <th>Début</th>
                        <th>Fin</th>
                        <th>Jours</th>
                        <th>Prix total</th>
                        <th>Statut</th>
                        <th>Créé le</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($reservations as $reservation)
                    <tr>
                        <td>{{ optional($reservation->vehicle)->title ?? '—' }}</td>
                            <td>{{ \Carbon\Carbon::parse($reservation->start_date)->format('d/m/Y') ?? '—' }}</td>
                            <td>{{ \Carbon\Carbon::parse($reservation->end_date)->format('d/m/Y') ?? '—' }}</td>
                        <td>{{ $reservation->days }}</td>
                        <td>
                            @if($reservation->total_price !== null)
                                €{{ number_format($reservation->total_price, 2) }}
                            @else
                                —
                            @endif
                        </td>
                        <td>
                            @if($reservation->status === 'confirmed')
                                <span class="badge bg-success">Confirmée</span>
                            @elseif($reservation->status === 'cancelled')
                                <span class="badge bg-secondary">Annulée</span>
                            @else
                                <span class="badge bg-warning text-dark">En attente</span>
                            @endif
                        </td>
                        <td>{{ $reservation->created_at->format('d/m/Y') }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
