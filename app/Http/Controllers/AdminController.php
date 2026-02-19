<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Reservation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        // Statistiques générales
        $totalVehicles = Vehicle::count();
        $totalReservations = Reservation::count();
        $totalUsers = User::where('is_admin', false)->count();
        $activeReservations = Reservation::where('status', 'confirmed')->count();
        
        // Revenus: join vehicles to compute price_per_day * days
        $totalRevenue = DB::table('reservations')
            ->join('vehicles', 'vehicles.id', '=', 'reservations.vehicle_id')
            ->where('reservations.status', 'confirmed')
            ->select(DB::raw('SUM(vehicles.price_per_day * DATEDIFF(reservations.end_date, reservations.start_date)) as aggregate'))
            ->value('aggregate') ?? 0;
        
        // Véhicules disponibles
        $availableVehicles = Vehicle::where('available', true)->count();
        
        // Réservations par statut (dernière semaine)
        $reservationsByStatus = Reservation::where('created_at', '>=', Carbon::now()->subDays(7))
            ->groupBy('status')
            ->select('status', DB::raw('count(*) as count'))
            ->get();
        
        // Revenus par jour (dernière semaine)
        $revenueByDay = DB::table('reservations')
            ->join('vehicles', 'vehicles.id', '=', 'reservations.vehicle_id')
            ->where('reservations.created_at', '>=', Carbon::now()->subDays(7))
            ->where('reservations.status', 'confirmed')
            ->groupBy(DB::raw('DATE(reservations.created_at)'))
            ->select(
                DB::raw('DATE(reservations.created_at) as date'),
                DB::raw('SUM(vehicles.price_per_day * DATEDIFF(reservations.end_date, reservations.start_date)) as revenue')
            )
            ->orderBy('date')
            ->get();
        
        // Véhicules par type
        $vehiclesByType = Vehicle::groupBy('type')
            ->select('type', DB::raw('count(*) as count'))
            ->get();
        
        // Réservations récentes
        $recentReservations = Reservation::with('vehicle')
            ->latest()
            ->limit(5)
            ->get();
        
        // Véhicules populaires
        $popularVehicles = Vehicle::withCount('reservations')
            ->orderBy('reservations_count', 'desc')
            ->limit(5)
            ->get();
        
        return view('admin.dashboard', compact(
            'totalVehicles',
            'totalReservations',
            'totalUsers',
            'activeReservations',
            'totalRevenue',
            'availableVehicles',
            'reservationsByStatus',
            'revenueByDay',
            'vehiclesByType',
            'recentReservations',
            'popularVehicles'
        ));
    }
}
