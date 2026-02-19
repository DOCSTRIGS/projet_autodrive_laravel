<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VehicleController extends Controller
{
    public function index(Request $request)
    {
        $types = ['Luxe', 'Economique', 'SUV', 'Utilitaire'];

        $query = Vehicle::query();

        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        if ($request->filled('price_min')) {
            $priceMinEur = \App\Support\Currency::xofToEur($request->input('price_min'));
            $query->where('price_per_day', '>=', $priceMinEur);
        }

        if ($request->filled('price_max')) {
            $priceMaxEur = \App\Support\Currency::xofToEur($request->input('price_max'));
            $query->where('price_per_day', '<=', $priceMaxEur);
        }

        if ($request->filled('transmission')) {
            $query->where('transmission', $request->input('transmission'));
        }

        if ($request->boolean('available_only')) {
            $query->where('available', true);
        }

        // Paginate to avoid loading all vehicles at once
        $vehicles = $query->orderBy('created_at', 'desc')->paginate(12)->withQueryString();

        $vehiclesByType = [];
        foreach ($types as $t) {
            $vehiclesByType[$t] = Vehicle::where('type', $t)->take(3)->get();
        }

        $favoriteIds = [];
        if (Auth::check()) {
            $favoriteIds = Auth::user()
                ->favoriteVehicles()
                ->pluck('vehicles.id')
                ->toArray();
        }

        return view('vehicles.index', compact('vehicles', 'types', 'vehiclesByType', 'favoriteIds'));
    }

    public function byType(string $type)
    {
        $types = ['Luxe', 'Economique', 'SUV', 'Utilitaire'];

        // Paginate by type to avoid heavy full result sets
        $vehicles = Vehicle::where('type', $type)->orderBy('created_at', 'desc')->paginate(12)->withQueryString();

        $favoriteIds = [];
        if (Auth::check()) {
            $favoriteIds = Auth::user()
                ->favoriteVehicles()
                ->pluck('vehicles.id')
                ->toArray();
        }

        return view('vehicles.index', compact('vehicles', 'types', 'favoriteIds'));
    }

    public function show(Vehicle $vehicle)
    {
        return view('vehicles.show', compact('vehicle'));
    }

    public function location(Vehicle $vehicle)
    {
        return view('vehicles.location', compact('vehicle'));
    }
}
