@extends('layouts.site')

@section('title', 'Promotions – AutoDrive')

@section('content')
<div class="container py-5">
    <h1 class="mb-4 fw-bold">Offres & Promotions AutoDrive</h1>
    <p class="text-muted mb-4">
        Profitez de nos offres spéciales pour louer votre véhicule au meilleur prix.
    </p>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title fw-bold">-15% week‑end</h5>
                    <p class="card-text small text-muted">
                        Réservez du vendredi au lundi et bénéficiez de 15% de réduction
                        sur le tarif journalier.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title fw-bold">Offre longue durée</h5>
                    <p class="card-text small text-muted">
                        À partir de 7 jours de location, contactez‑nous pour un tarif
                        personnalisé et dégressif.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title fw-bold">Jeunes conducteurs</h5>
                    <p class="card-text small text-muted">
                        Des véhicules adaptés et une offre spéciale pour les conducteurs
                        de moins de 25 ans.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
