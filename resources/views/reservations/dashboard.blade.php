@extends('layouts.site')

@section('title', 'Mes réservations')

@section('content')
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }

        /* HERO SECTION */
        .dashboard-hero {
            background: linear-gradient(135deg, #1a1a2e 0%, #0f3460 100%);
            color: white;
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 50px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            position: relative;
            height: 450px;
            display: flex;
            align-items: center;
        }

        /* Background image with styling */
        .dashboard-hero::before {
            content: '';
            position: absolute;
            right: 0;
            top: 0;
            width: 50%;
            height: 100%;
            background: linear-gradient(to left, rgba(255,255,255,0.1) 0%, transparent 100%),
                        url('/images/vehicles/bmw.jpg');
            background-size: cover;
            background-position: center right;
            background-repeat: no-repeat;
            z-index: 1;
            opacity: 0.9;
        }

        .dashboard-hero-content {
            position: relative;
            z-index: 2;
            padding: 60px;
            max-width: 50%;
        }

        .dashboard-hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            text-shadow: 2px 4px 8px rgba(0, 0, 0, 0.4);
            letter-spacing: -1px;
        }

        .dashboard-hero p {
            font-size: 1.3rem;
            opacity: 0.95;
            margin-bottom: 0;
            font-weight: 300;
            text-shadow: 1px 2px 4px rgba(0, 0, 0, 0.3);
        }

        /* RESERVATIONS CONTAINER */
        .reservations-list {
            margin-bottom: 40px;
        }

        .reservation-card {
            background: white;
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 25px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border-left: 5px solid #1a1a2e;
            position: relative;
            overflow: hidden;
        }

        .reservation-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.6s;
            z-index: 0;
        }

        .reservation-card:hover::before {
            left: 100%;
        }

        .reservation-card:hover {
            transform: translateX(8px);
            box-shadow: 0 12px 40px rgba(26, 26, 46, 0.15);
            border-left-color: #0066ff;
        }

        .reservation-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
            position: relative;
            z-index: 1;
        }

        .vehicle-title {
            font-size: 1.6rem;
            font-weight: 700;
            color: #1a1a2e;
            margin: 0;
        }

        .status-badge {
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: 700;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .badge-confirmed {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
            box-shadow: 0 4px 15px rgba(21, 87, 36, 0.2);
        }

        .badge-cancelled {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
            box-shadow: 0 4px 15px rgba(114, 28, 36, 0.2);
        }

        .badge-pending {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            color: #856404;
            box-shadow: 0 4px 15px rgba(133, 100, 4, 0.2);
        }

        .reservation-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 25px;
            position: relative;
            z-index: 1;
        }

        .detail-item {
            display: flex;
            flex-direction: column;
        }

        .detail-label {
            font-size: 0.8rem;
            color: #999;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .detail-value {
            font-size: 1.3rem;
            color: #1a1a2e;
            font-weight: 700;
        }

        .detail-value.price {
            background: linear-gradient(135deg, #00d4ff 0%, #0066ff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-size: 1.5rem;
        }

        /* EMPTY STATE */
        .empty-state {
            text-align: center;
            padding: 80px 40px;
            background: linear-gradient(135deg, white 0%, #f9f9f9 100%);
            border-radius: 20px;
            border: 2px dashed #e0e0e0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            margin-top: 40px;
        }

        .empty-state h3 {
            color: #1a1a2e;
            margin-bottom: 15px;
            font-size: 1.8rem;
            font-weight: 700;
        }

        .empty-state p {
            color: #999;
            margin: 0;
            font-size: 1.1rem;
        }

        .empty-state::before {
            content: '🚗';
            display: block;
            font-size: 80px;
            margin-bottom: 20px;
            opacity: 0.3;
        }

        /* HEADING */
        .page-title {
            color: #1a1a2e;
            margin-bottom: 40px;
            font-size: 2rem;
            font-weight: 700;
            text-align: center;
        }
    </style>

    <div class="dashboard-hero">
        <div class="dashboard-hero-content">
            <h1>Mes Réservations</h1>
            <p>Suivi et gestion de vos locations premium</p>
        </div>
    </div>

    @if($reservations->isEmpty())
        <div class="empty-state">
            <h3>Pas de réservations actuellement</h3>
            <p>Découvrez notre collection et réservez votre prochain véhicule</p>
        </div>
    @else
        <div class="reservations-list">
            @foreach($reservations as $reservation)
                <div class="reservation-card">
                    <div class="reservation-header">
                        <h3 class="vehicle-title">{{ optional($reservation->vehicle)->title ?? '—' }}</h3>
                        <span class="status-badge badge-{{ $reservation->status }}">
                            @if($reservation->status === 'confirmed')
                                ✓ Confirmée
                            @elseif($reservation->status === 'cancelled')
                                ✗ Annulée
                            @else
                                ⏳ En attente
                            @endif
                        </span>
                    </div>

                    <div class="reservation-details">
                        <div class="detail-item">
                            <span class="detail-label">📅 Date de début</span>
                            <span class="detail-value">{{ \Carbon\Carbon::parse($reservation->start_date)->format('d/m/Y') ?? '—' }}</span>
                        </div>

                        <div class="detail-item">
                            <span class="detail-label">📅 Date de fin</span>
                            <span class="detail-value">{{ \Carbon\Carbon::parse($reservation->end_date)->format('d/m/Y') ?? '—' }}</span>
                        </div>

                        <div class="detail-item">
                            <span class="detail-label">⏱️ Durée</span>
                            <span class="detail-value">{{ $reservation->days }} jour{{ $reservation->days > 1 ? 's' : '' }}</span>
                        </div>

                        <div class="detail-item">
                            <span class="detail-label">💳 Montant total</span>
                            <span class="detail-value price">
                                @if($reservation->total_price !== null)
                                    €{{ number_format($reservation->total_price, 2) }}
                                @else
                                    —
                                @endif
                            </span>
                        </div>

                        <div class="detail-item">
                            <span class="detail-label">📝 Créé le</span>
                            <span class="detail-value">{{ $reservation->created_at->format('d/m/Y') }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
