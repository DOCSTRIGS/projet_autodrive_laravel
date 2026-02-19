@extends('layouts.admin')

@section('page-title', 'Dashboard Administrateur')
@section('page-subtitle', 'Vue d\'ensemble et statistiques')

@section('content')
<div style="background: transparent;">
    <div>
        
        <!-- HEADER -->
        <div style="margin-bottom: 40px;">
            <h1 style="font-size: 2.5rem; font-weight: 800; color: #0f172a; margin: 0;">Dashboard Administrateur</h1>
            <p style="color: #64748b; font-size: 1rem; margin-top: 5px;">Bienvenue sur votre tableau de bord</p>
        </div>

        <!-- KPI CARDS -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 40px;">
            
            <!-- Total Véhicules -->
            <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); border-left: 4px solid #1d4ed8;">
                <p style="color: #64748b; font-size: 0.9rem; margin: 0 0 10px 0; font-weight: 600;">TOTAL VÉHICULES</p>
                <h3 style="font-size: 2.5rem; font-weight: 800; color: #1d4ed8; margin: 0;">{{ $totalVehicles }}</h3>
                <p style="color: #94a3b8; font-size: 0.85rem; margin-top: 10px;">{{ $availableVehicles }} disponibles</p>
            </div>

            <!-- Réservations Actives -->
            <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); border-left: 4px solid #10b981;">
                <p style="color: #64748b; font-size: 0.9rem; margin: 0 0 10px 0; font-weight: 600;">RÉSERVATIONS ACTIVES</p>
                <h3 style="font-size: 2.5rem; font-weight: 800; color: #10b981; margin: 0;">{{ $activeReservations }}</h3>
                <p style="color: #94a3b8; font-size: 0.85rem; margin-top: 10px;">Total: {{ $totalReservations }}</p>
            </div>

            <!-- Utilisateurs -->
            <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); border-left: 4px solid #f59e0b;">
                <p style="color: #64748b; font-size: 0.9rem; margin: 0 0 10px 0; font-weight: 600;">UTILISATEURS</p>
                <h3 style="font-size: 2.5rem; font-weight: 800; color: #f59e0b; margin: 0;">{{ $totalUsers }}</h3>
                <p style="color: #94a3b8; font-size: 0.85rem; margin-top: 10px;">Clients actifs</p>
            </div>

            <!-- Revenu Total -->
            <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); border-left: 4px solid #e63946;">
                <p style="color: #64748b; font-size: 0.9rem; margin: 0 0 10px 0; font-weight: 600;">REVENU TOTAL</p>
                <h3 style="font-size: 2.5rem; font-weight: 800; color: #e63946; margin: 0;">{{ number_format($totalRevenue / 1000, 1) }}k</h3>
                <p style="color: #94a3b8; font-size: 0.85rem; margin-top: 10px;">En devises locales</p>
            </div>
        </div>

        <!-- CHARTS ROW -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 20px; margin-bottom: 40px;">
            
            <!-- Revenus par jour -->
            <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                <h3 style="font-size: 1.2rem; font-weight: 700; color: #0f172a; margin: 0 0 20px 0;">Revenus - 7 derniers jours</h3>
                <canvas id="revenueChart" style="max-height: 250px;"></canvas>
            </div>

            <!-- Réservations par statut -->
            <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                <h3 style="font-size: 1.2rem; font-weight: 700; color: #0f172a; margin: 0 0 20px 0;">Réservations par statut</h3>
                <canvas id="statusChart" style="max-height: 250px;"></canvas>
            </div>
        </div>

        <!-- CHARTS ROW 2 -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 20px; margin-bottom: 40px;">
            
            <!-- Véhicules par type -->
            <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                <h3 style="font-size: 1.2rem; font-weight: 700; color: #0f172a; margin: 0 0 20px 0;">Véhicules par type</h3>
                <canvas id="typeChart" style="max-height: 250px;"></canvas>
            </div>

            <!-- Placeholder pour future carte -->
            <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                <h3 style="font-size: 1.2rem; font-weight: 700; color: #0f172a; margin: 0 0 20px 0;">Taux d'occupation</h3>
                <div style="display: flex; align-items: center; justify-content: center; height: 250px;">
                    <div style="text-align: center;">
                        <p style="font-size: 3rem; font-weight: 800; color: #1d4ed8; margin: 0;">
                            {{ round(($totalReservations / max($totalVehicles, 1)) * 100, 1) }}%
                        </p>
                        <p style="color: #64748b; margin-top: 10px; font-size: 0.9rem;">Moyenne d'occupation</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- TABLES -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(500px, 1fr)); gap: 20px;">
            
            <!-- Réservations récentes -->
            <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                <h3 style="font-size: 1.2rem; font-weight: 700; color: #0f172a; margin: 0 0 20px 0;">Réservations récentes</h3>
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 2px solid #e2e8f0;">
                            <th style="text-align: left; padding: 12px 0; color: #64748b; font-weight: 600; font-size: 0.85rem;">Client</th>
                            <th style="text-align: left; padding: 12px 0; color: #64748b; font-weight: 600; font-size: 0.85rem;">Véhicule</th>
                            <th style="text-align: left; padding: 12px 0; color: #64748b; font-weight: 600; font-size: 0.85rem;">Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentReservations as $reservation)
                            <tr style="border-bottom: 1px solid #e2e8f0;">
                                <td style="padding: 12px 0; color: #0f172a; font-size: 0.9rem;">{{ $reservation->user->name ?? 'N/A' }}</td>
                                <td style="padding: 12px 0; color: #0f172a; font-size: 0.9rem;">{{ $reservation->vehicle->brand }} {{ $reservation->vehicle->model }}</td>
                                <td style="padding: 12px 0;">
                                    <span style="display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; background: {{ $reservation->status == 'confirmed' ? '#d1fae5' : '#fef3c7' }}; color: {{ $reservation->status == 'confirmed' ? '#047857' : '#92400e' }};">
                                        {{ ucfirst($reservation->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" style="padding: 20px; text-align: center; color: #94a3b8;">Pas de réservations</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Véhicules populaires -->
            <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                <h3 style="font-size: 1.2rem; font-weight: 700; color: #0f172a; margin: 0 0 20px 0;">Véhicules populaires</h3>
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 2px solid #e2e8f0;">
                            <th style="text-align: left; padding: 12px 0; color: #64748b; font-weight: 600; font-size: 0.85rem;">Véhicule</th>
                            <th style="text-align: left; padding: 12px 0; color: #64748b; font-weight: 600; font-size: 0.85rem;">Réservations</th>
                            <th style="text-align: left; padding: 12px 0; color: #64748b; font-weight: 600; font-size: 0.85rem;">Type</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($popularVehicles as $vehicle)
                            <tr style="border-bottom: 1px solid #e2e8f0;">
                                <td style="padding: 12px 0; color: #0f172a; font-size: 0.9rem;">{{ $vehicle->brand }} {{ $vehicle->model }}</td>
                                <td style="padding: 12px 0; color: #0f172a; font-size: 0.9rem; font-weight: 600;">{{ $vehicle->reservations_count }}</td>
                                <td style="padding: 12px 0; color: #0f172a; font-size: 0.9rem;">{{ $vehicle->type }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" style="padding: 20px; text-align: center; color: #94a3b8;">Pas de véhicules</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>

<script>
    // Revenus par jour
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($revenueByDay->pluck('date')->map(fn($d) => \Carbon\Carbon::parse($d)->format('d M'))->toArray()) !!},
            datasets: [{
                label: 'Revenus (XOF)',
                data: {!! json_encode($revenueByDay->pluck('revenue')->toArray()) !!},
                borderColor: '#1d4ed8',
                backgroundColor: 'rgba(29, 78, 216, 0.1)',
                tension: 0.4,
                fill: true,
                borderWidth: 2,
                pointRadius: 4,
                pointBackgroundColor: '#1d4ed8',
                pointBorderColor: '#fff',
                pointBorderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { color: '#64748b' },
                    grid: { color: '#e2e8f0' }
                },
                x: {
                    ticks: { color: '#64748b' },
                    grid: { color: '#e2e8f0' }
                }
            }
        }
    });

    // Réservations par statut
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($reservationsByStatus->pluck('status')->toArray()) !!},
            datasets: [{
                data: {!! json_encode($reservationsByStatus->pluck('count')->toArray()) !!},
                backgroundColor: [
                    '#1d4ed8',
                    '#10b981',
                    '#f59e0b',
                    '#e63946'
                ],
                borderColor: '#fff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { color: '#64748b', padding: 15, font: { size: 13 } }
                }
            }
        }
    });

    // Véhicules par type
    const typeCtx = document.getElementById('typeChart').getContext('2d');
    new Chart(typeCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($vehiclesByType->pluck('type')->toArray()) !!},
            datasets: [{
                label: 'Nombre de véhicules',
                data: {!! json_encode($vehiclesByType->pluck('count')->toArray()) !!},
                backgroundColor: '#1d4ed8',
                borderColor: '#1d4ed8',
                borderWidth: 1,
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            indexAxis: 'y',
            plugins: {
                legend: { display: false }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: { color: '#64748b' },
                    grid: { color: '#e2e8f0' }
                },
                y: {
                    ticks: { color: '#64748b' },
                    grid: { display: false }
                }
            }
        }
    });
</script>

<style>
    @media (max-width: 768px) {
        h1 { font-size: 1.8rem !important; }
        div > p { font-size: 0.85rem !important; }
    }
</style>

@endsection
