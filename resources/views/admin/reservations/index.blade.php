@extends('layouts.admin')

@section('page-title', 'Réservations')
@section('page-subtitle', 'Gérer les réservations')

@section('content')
    <div style="background:white; padding:18px; border-radius:10px; box-shadow: 0 4px 18px rgba(2,6,23,0.06);">
        <h3 style="margin-top:0; margin-bottom:12px;">Toutes les réservations</h3>

        @if(session('success'))
            <div style="margin-bottom:12px; padding:10px; background:#ecfdf5; border:1px solid #bbf7d0; color:#065f46; border-radius:8px;">{{ session('success') }}</div>
        @endif

        @if($reservations->isEmpty())
            <p class="text-gray-500">Aucune réservation pour le moment.</p>
        @else
            <div style="overflow-x:auto;">
                <table style="width:100%; border-collapse:collapse; font-size:0.95rem;">
                    <thead style="background:#f8fafc; color:#475569; text-align:left;">
                        <tr>
                            <th style="padding:12px;">#</th>
                            <th style="padding:12px;">Véhicule</th>
                            <th style="padding:12px;">Client</th>
                            <th style="padding:12px;">Email</th>
                            <th style="padding:12px;">Dates</th>
                            <th style="padding:12px;">Statut</th>
                            <th style="padding:12px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reservations as $r)
                            <tr style="border-top:1px solid #eef2f7;">
                                <td style="padding:12px;">{{ $r->id }}</td>
                                <td style="padding:12px;"><strong>{{ $r->vehicle->brand }} {{ $r->vehicle->model }}</strong><div style="color:#94a3b8; font-size:0.85rem;">ID: {{ $r->vehicle_id }}</div></td>
                                <td style="padding:12px;">{{ $r->full_name }}</td>
                                <td style="padding:12px;">{{ $r->email }}</td>
                                <td style="padding:12px;">{{ $r->start_date }} → {{ $r->end_date }}</td>
                                <td style="padding:12px;">
                                    @if($r->status === 'pending')
                                        <span style="background:#fef3c7; color:#92400e; padding:4px 10px; border-radius:999px; font-weight:600;">En attente</span>
                                    @elseif($r->status === 'confirmed')
                                        <span style="background:#d1fae5; color:#047857; padding:4px 10px; border-radius:999px; font-weight:600;">Confirmée</span>
                                    @elseif($r->status === 'cancelled')
                                        <span style="background:#e6e6e6; color:#374151; padding:4px 10px; border-radius:999px; font-weight:600;">Annulée</span>
                                    @else
                                        <span style="background:#eef2ff; color:#3730a3; padding:4px 10px; border-radius:999px; font-weight:600;">{{ $r->status }}</span>
                                    @endif
                                </td>
                                <td style="padding:12px;">
                                    <form method="POST" action="{{ route('admin.reservations.update', $r) }}" style="display:flex; gap:8px;">
                                        @csrf @method('PATCH')
                                        <button name="action" value="confirmed" style="background:#10b981; color:#fff; padding:8px 12px; border-radius:8px; border:none; font-weight:700;">Confirmer</button>
                                        <button name="action" value="cancelled" style="background:#ef4444; color:#fff; padding:8px 12px; border-radius:8px; border:none; font-weight:700;">Annuler</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

@endsection
