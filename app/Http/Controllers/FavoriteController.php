<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Favorite;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function toggle(Request $request, Vehicle $vehicle)
    {
        $user = $request->user();

        $existing = Favorite::where('user_id', $user->id)
            ->where('vehicle_id', $vehicle->id)
            ->first();

        if ($existing) {
            $existing->delete(); // retire des favoris
        } else {
            Favorite::create([
                'user_id'    => $user->id,
                'vehicle_id' => $vehicle->id,
            ]);
        }

        return back();
    }
}
