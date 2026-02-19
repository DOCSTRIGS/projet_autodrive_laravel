<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = \App\Models\Vehicle::query();

        if ($q = request('q')) {
            $query->where(function($w) use ($q) {
                $w->where('brand', 'like', "%{$q}%")->orWhere('model', 'like', "%{$q}%");
            });
        }

        if ($type = request('type')) {
            $query->where('type', $type);
        }

        $vehicles = $query->orderBy('created_at', 'desc')->get();

        $types = \App\Models\Vehicle::select('type')->distinct()->pluck('type')->filter()->values();

        return view('admin.vehicles.index', compact('vehicles', 'types'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.vehicles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'brand'         => 'required|string|max:255',
            'model'         => 'required|string|max:255',
            'type'          => 'required|string|max:255',
            'price_per_day' => 'required|numeric|min:0',
            'transmission'  => 'required|string|max:50',
            'seats'         => 'required|integer|min:1',
            'available'     => 'required|boolean',
            'description'   => 'nullable|string',
            'image'         => 'nullable|string',
            'latitude'      => 'nullable|numeric',
            'longitude'     => 'nullable|numeric',
        ]);

        \App\Models\Vehicle::create($data);

        return redirect()
            ->route('admin.vehicles.index')
            ->with('success', 'Véhicule créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(\App\Models\Vehicle $vehicle)
    {
        return view('admin.vehicles.edit', compact('vehicle'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, \App\Models\Vehicle $vehicle)
    {
        $data = $request->validate([
            'brand'         => 'required|string|max:255',
            'model'         => 'required|string|max:255',
            'type'          => 'required|string|max:255',
            'price_per_day' => 'required|numeric|min:0',
            'transmission'  => 'required|string|max:50',
            'seats'         => 'required|integer|min:1',
            'available'     => 'required|boolean',
            'description'   => 'nullable|string',
            'image'         => 'nullable|string',
            'latitude'      => 'nullable|numeric',
            'longitude'     => 'nullable|numeric',
        ]);

        $vehicle->update($data);

        return redirect()
            ->route('admin.vehicles.index')
            ->with('success', 'Véhicule mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(\App\Models\Vehicle $vehicle)
    {
        $vehicle->delete();

        return redirect()
            ->route('admin.vehicles.index')
            ->with('success', 'Véhicule supprimé avec succès.');
    }
}
