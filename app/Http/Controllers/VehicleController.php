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
            $query->where('price_per_day', '>=', $request->input('price_min'));
        }

        if ($request->filled('price_max')) {
            $query->where('price_per_day', '<=', $request->input('price_max'));
        }

        if ($request->filled('transmission')) {
            $query->where('transmission', $request->input('transmission'));
        }

        if ($request->boolean('available_only')) {
            $query->where('available', true);
        }

        $vehicles = $query->orderBy('created_at', 'desc')->get();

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

        $vehicles = Vehicle::where('type', $type)->get();

        $favoriteIds = [];
        if (Auth::check()) {
            $favoriteIds = Auth::user()
                ->favoriteVehicles()
                ->pluck('vehicles.id')
                ->toArray();
        }

        return view('vehicles.index', compact('vehicles', 'types', 'type', 'favoriteIds'));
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
