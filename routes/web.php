<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\Admin\VehicleController as AdminVehicleController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Page d'accueil : landing page 'welcome'
Route::view('/', 'welcome')->name('home');

// Liste complète de tous les véhicules
Route::get('/vehicles', [VehicleController::class, 'index'])->name('vehicles.index');

// Liste des véhicules filtrés par type (Luxe, Economique, SUV, Utilitaire)
Route::get('/vehicles/type/{type}', [VehicleController::class, 'byType'])->name('vehicles.byType');

// Détail d’un véhicule
Route::get('/vehicles/{vehicle}', [VehicleController::class, 'show'])->name('vehicles.show');

// Localisation d’un véhicule
Route::get('/vehicles/{vehicle}/location', [VehicleController::class, 'location'])
    ->name('vehicles.location');

// Soumission d’une réservation (formulaire)
Route::post('/vehicles/{vehicle}/reservations', [ReservationController::class, 'store'])
    ->name('reservations.store');

// Dashboard Breeze (optionnel)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Routes profile de Breeze
Route::middleware(['auth', 'prevent_admin'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Routes ADMIN protégées par auth + is_admin
Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');

    Route::resource('admin/vehicles', AdminVehicleController::class)
        ->names('admin.vehicles');

    Route::get('/admin/reservations', [ReservationController::class, 'index'])
        ->name('admin.reservations.index');

    Route::patch('/admin/reservations/{reservation}', [ReservationController::class, 'update'])
        ->name('admin.reservations.update');

    Route::get('/admin/users', [UserController::class, 'index'])
        ->name('admin.users.index');

    // Export CSV endpoints for admin
    Route::get('/admin/vehicles-export', function () {
        if (! auth()->check() || ! auth()->user()->is_admin) abort(403);
        $filename = 'vehicles_export_'.date('Ymd_His').'.csv';
        $vehicles = \App\Models\Vehicle::query()
            ->when(request('q'), fn($q) => $q->where('brand', 'like', '%'.request('q').'%')->orWhere('model', 'like', '%'.request('q').'%'))
            ->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ];

        $callback = function () use ($vehicles) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['id','brand','model','type','price_per_day','transmission','available']);
            foreach ($vehicles as $v) {
                fputcsv($handle, [$v->id, $v->brand, $v->model, $v->type, $v->price_per_day, $v->transmission, $v->available]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    })->name('admin.vehicles.export');

    Route::get('/admin/reservations-export', function () {
        if (! auth()->check() || ! auth()->user()->is_admin) abort(403);
        $filename = 'reservations_export_'.date('Ymd_His').'.csv';
        $reservations = \App\Models\Reservation::with('vehicle')
            ->when(request('q'), fn($q) => $q->where('full_name', 'like', '%'.request('q').'%')->orWhere('email', 'like', '%'.request('q').'%'))
            ->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ];

        $callback = function () use ($reservations) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['id','vehicle','client','email','start_date','end_date','status']);
            foreach ($reservations as $r) {
                fputcsv($handle, [$r->id, $r->vehicle->brand.' '.$r->vehicle->model, $r->full_name, $r->email, $r->start_date, $r->end_date, $r->status]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    })->name('admin.reservations.export');
});

// Favoris (réservé aux utilisateurs connectés)
Route::middleware(['auth', 'prevent_admin'])->group(function () {
    Route::post('/vehicles/{vehicle}/favorite', [FavoriteController::class, 'toggle'])
        ->name('vehicles.favorite');
});

// Pages statiques
Route::view('/promotions', 'pages.promotions')->name('promotions');
Route::view('/a-propos', 'pages.about')->name('about');

// Page contact (formulaire + envoi)
Route::view('/contact', 'pages.contact')->name('contact');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

Route::view('/faq', 'pages.faq')->name('faq');

Route::middleware(['auth', 'prevent_admin'])->group(function () {
    // Dashboard personnel des réservations pour le client connecté
    Route::get('/mes-reservations', [ReservationController::class, 'myReservations'])
        ->name('reservations.my');
    Route::get('/reservations/{reservation}/payment', [PaymentController::class, 'create'])
        ->name('reservations.payment.create');
    Route::post('/reservations/{reservation}/payment', [PaymentController::class, 'store'])
        ->name('reservations.payment.store');
});

// Routes d'auth (Breeze)
require __DIR__.'/auth.php';
