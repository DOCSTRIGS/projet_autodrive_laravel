@extends('layouts.site')

@section('title', 'Véhicules - AutoDrive')

@section('content')

<style>
    body {
        background: radial-gradient(circle at top, #e5f0ff 0, #f3f4f6 40%, #e5e7eb 100%);
    }

    /* NAVBAR / LOGO / LIENS HAUT */
    .navbar {
        backdrop-filter: blur(10px);
        background: rgba(255, 255, 255, 0.9) !important;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
    }

    .navbar-brand {
        font-weight: 900;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #1d4ed8 !important;
    }

    .navbar-brand::before {
        content: '';
        margin-right: 6px;
        font-size: 1.1rem;
    }

    .navbar-nav .nav-link {
        font-weight: 500;
        font-size: 0.92rem;
        color: #4b5563;
        position: relative;
        padding-inline: 14px;
        transition: color .15s ease;
    }

    .navbar-nav .nav-link::after {
        content: '';
        position: absolute;
        left: 50%;
        bottom: 2px;
        width: 0;
        height: 2px;
        background: linear-gradient(90deg, #1d4ed8, #22c55e);
        border-radius: 999px;
        transform: translateX(-50%);
        transition: width .18s ease;
    }

    .navbar-nav .nav-link:hover {
        color: #1d4ed8;
    }

    .navbar-nav .nav-link:hover::after {
        width: 70%;
    }

    /* ENSEMBLE CATALOGUE */
    .catalog-wrapper {
        background: rgba(255, 255, 255, 0.9);
        border-radius: 24px;
        padding: 28px 24px 32px;
        border: 1px solid rgba(148, 163, 184, 0.4);
        color: #111827;
        box-shadow: 0 22px 60px rgba(15, 23, 42, 0.14);
        backdrop-filter: blur(18px);
    }

    /* TITRE PRINCIPAL */
    .catalog-header-title {
        text-transform: uppercase;
        font-size: 2rem;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: 0.18em;
        margin-bottom: 0.2rem;
    }

    .catalog-subtitle {
        font-size: 0.9rem;
        color: #64748b;
    }

    /* CARTES / BLOCS */
    .filter-card, .category-card, .vehicle-card {
        background: linear-gradient(135deg, #ffffff 0%, #f9fafb 45%, #eff6ff 100%);
        border-radius: 18px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 14px 40px rgba(15, 23, 42, 0.08);
        transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
    }

    .filter-card:hover,
    .category-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 18px 50px rgba(15, 23, 42, 0.12);
        border-color: #bfdbfe;
    }

    .vehicle-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 22px 60px rgba(15, 23, 42, 0.16);
        border-color: #bfdbfe;
    }

    /* FORMULAIRES/FILTRES */
    .filter-card label.form-label {
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.12em;
        color: #6b7280;
    }

    .filter-card .form-control,
    .filter-card .form-select {
        border-radius: 999px;
        border-color: #e5e7eb;
        font-size: 0.9rem;
        padding-inline: 14px;
        background: #f9fafb;
    }

    .filter-card .form-control:focus,
    .filter-card .form-select:focus {
        border-color: #1d4ed8;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18);
        background: #ffffff;
    }

    .form-check-label {
        font-size: 0.85rem;
        color: #4b5563;
    }

    /* PETITS ICÔNES DANS LES LABELS (VERSION FUTURISTE SIMPLE) */
    .filter-card .form-label::before {
        display: inline-block;
        margin-right: 6px;
        opacity: 0.7;
        font-size: 0.8rem;
    }

    .filter-card .form-label[for="available_only"]::before {
        content: '✓';
    }

    /* TITRES SECTIONS */
    .category-card h2.h6,
    #vehicles-list > h2.h6 {
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: #6b7280;
        font-size: 0.78rem;
    }

    /* BOUTONS CATÉGORIES */
    .btn-outline-secondary.btn-sm {
        border-radius: 999px;
        border-color: #d1d5db;
        color: #4b5563;
        padding-inline: 16px;
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        transition: all .15s ease;
        background: #ffffff;
    }

    .btn-outline-secondary.btn-sm.active,
    .btn-outline-secondary.btn-sm:hover {
        background: linear-gradient(135deg, #1d4ed8, #2563eb);
        color: #ffffff;
        border-color: #1d4ed8;
        box-shadow: 0 6px 16px rgba(37, 99, 235, 0.25);
    }

    /* VEHICULES */
    .vehicle-image-wrap {
        border-radius: 18px 18px 0 0;
        background: radial-gradient(circle at top, #dbeafe 0%, #eff6ff 40%, #ffffff 100%);
    }

    .vehicle-image-wrap img {
        transition: transform .25s ease;
    }

    .vehicle-card:hover .vehicle-image-wrap img {
        transform: scale(1.03);
    }

    .price-main {
        font-weight: 800;
        color: #1d4ed8;
        font-size: 1.1rem;
    }

    .price-sub {
        font-size: 0.8rem;
        color: #6b7280;
    }

    .icon-btn-round {
        width: 32px;
        height: 32px;
        border-radius: 999px;
        border: 1px solid #d1d5db;
        background: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #111827;
        font-size: 0.9rem;
        transition: all .18s ease;
    }

    .icon-btn-round:hover {
        background: #eff6ff;
        border-color: #60a5fa;
        color: #1d4ed8;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(37, 99, 235, 0.25);
    }

    .availability-badge {
        font-size: 0.75rem;
        padding: 2px 10px;
        border-radius: 999px;
    }

    .availability-badge.bg-success-subtle {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #22c55e;
    }

    .availability-badge.bg-danger-subtle {
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #ef4444;
    }

    /* PASTILLE TYPE VEHICULE */
    .vehicle-meta-type::before {
        content: '';
        display: inline-block;
        width: 8px;
        height: 8px;
        border-radius: 999px;
        margin-right: 6px;
        background: #1d4ed8;
    }

    /* ANIMATION APPARITION CARTES */
    @keyframes cardFadeIn {
        from {
            opacity: 0;
            transform: translateY(8px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .vehicle-card {
        animation: cardFadeIn .25s ease-out;
    }

    /* BOUTONS PRINCIPAUX */
    .btn-primary {
        background: linear-gradient(135deg, #1d4ed8, #2563eb);
        border-color: #2563eb;
        font-weight: 600;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        border-radius: 999px;
        padding-inline: 18px;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #1e40af, #1d4ed8);
        border-color: #1e40af;
    }

    .btn-outline-primary.btn-sm {
        border-radius: 999px;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }
</style>


<div class="catalog-wrapper mb-4">
    {{-- HEADER CENTRÉ --}}
    <div class="mb-3 text-center">
        <h1 class="catalog-header-title">Location de voitures AutoDrive</h1>
        <p class="catalog-subtitle">
            Filtrez par type, prix et transmission pour trouver rapidement le véhicule qui vous convient.
        </p>
    </div>

    {{-- BARRE DE RECHERCHE --}}
    <section class="mb-4">
        <div class="filter-card p-3">
            <form method="GET" action="{{ route('vehicles.index') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Type</label>
                    <select name="type" class="form-select">
                        <option value="">Tous les types</option>
                        @foreach($types as $t)
                            <option value="{{ $t }}" {{ request('type') == $t ? 'selected' : '' }}>
                                {{ $t }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Prix min (XOF)</label>
                    <input type="number" name="price_min" value="{{ request('price_min') }}"
                           class="form-control" placeholder="Ex : 30000">
                </div>

                <div class="col-md-2">
                    <label class="form-label">Prix max (XOF)</label>
                    <input type="number" name="price_max" value="{{ request('price_max') }}"
                           class="form-control" placeholder="Ex : 120000">
                </div>

                <div class="col-md-2">
                    <label class="form-label">Transmission</label>
                    <select name="transmission" class="form-select">
                        <option value="">Toutes</option>
                        <option value="Manuelle" {{ request('transmission') == 'Manuelle' ? 'selected' : '' }}>Manuelle</option>
                        <option value="Automatique" {{ request('transmission') == 'Automatique' ? 'selected' : '' }}>Automatique</option>
                    </select>
                </div>

                <div class="col-md-3 d-flex justify-content-between">
                    <div class="form-check align-self-center">
                        <input class="form-check-input" type="checkbox" name="available_only" value="1"
                               id="available_only" {{ request('available_only') ? 'checked' : '' }}>
                        <label class="form-check-label" for="available_only">
                            Disponibles seulement
                        </label>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        Rechercher
                    </button>
                </div>
            </form>
        </div>
    </section>

    {{-- CATÉGORIES --}}
    <section class="mb-4">
        <div class="category-card p-3">
            <h2 class="h6 mb-3">Catégories</h2>
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a href="{{ route('vehicles.index') }}"
                   class="btn btn-outline-secondary btn-sm {{ !isset($type) ? 'active' : '' }}">
                    Tous
                </a>
                @foreach($types as $t)
                    <a href="{{ route('vehicles.byType', ['type' => $t]) }}"
                       class="btn btn-outline-secondary btn-sm {{ (isset($type) && $type == $t) ? 'active' : '' }}">
                        {{ $t }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- LISTE DES VÉHICULES --}}
    <section id="vehicles-list">
        <h2 class="h6 mb-3">
            @isset($type) Catégorie : {{ $type }} @else Tous les véhicules @endisset
        </h2>

        <div class="row g-3">
            @forelse($vehicles as $vehicle)
                <div class="col-md-6 col-lg-4">
                    <div class="vehicle-card h-100">
                        <div class="ratio ratio-4x3 vehicle-image-wrap">
                              <a href="{{ route('vehicles.show', $vehicle) }}">
                              @php
                                 $thumb = \Illuminate\Support\Str::replaceLast('.', '_thumb.', $vehicle->image);
                              @endphp
                              <img src="{{ asset( file_exists(public_path($thumb)) ? $thumb : $vehicle->image ) }}"
                                  class="w-100 h-100"
                                  loading="lazy"
                                  style="object-fit:contain; padding:16px;"
                                  alt="{{ $vehicle->brand }} {{ $vehicle->model }}">
                           </a>
                        </div>
                        <div class="px-3 py-3 border-top" style="border-color:#e5e7eb;">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <div style="font-weight:600;">
                                    {{ $vehicle->brand }} {{ $vehicle->model }}
                                </div>
                                <span class="availability-badge {{ $vehicle->available ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                                    {{ $vehicle->available ? 'Disponible' : 'Indisponible' }}
                                </span>
                            </div>
                            <div class="mb-2 vehicle-meta-type" style="font-size:0.85rem; color:#6b7280;">
                                {{ $vehicle->type }} • {{ $vehicle->transmission }} • {{ $vehicle->seats }} places
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div>
                                    <div class="price-main">{{ number_format(\App\Support\Currency::eurToXof($vehicle->price_per_day), 0, ',', ' ') }} XOF</div>
                                    <div class="price-sub">par jour</div>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <a href="{{ route('vehicles.location', $vehicle) }}"
                                       class="icon-btn-round" title="Voir la localisation">
                                        <i class="bi bi-geo-alt"></i>
                                    </a>

                                    @auth
                                        <form method="POST" action="{{ route('vehicles.favorite', $vehicle) }}">
                                            @csrf
                                            <button type="submit"
                                                    class="icon-btn-round"
                                                    title="Ajouter aux favoris">
                                                @if(in_array($vehicle->id, $favoriteIds ?? []))
                                                    <i class="bi bi-heart-fill text-danger"></i>
                                                @else
                                                    <i class="bi bi-heart"></i>
                                                @endif
                                            </button>
                                        </form>
                                    @else
                                        <button type="button"
                                                class="icon-btn-round"
                                                title="Connectez-vous pour ajouter aux favoris"
                                                onclick="alert('Connectez-vous pour ajouter à vos favoris');">
                                            <i class="bi bi-heart"></i>
                                        </button>
                                    @endauth
                                </div>
                            </div>
                            <div class="d-flex justify-content-end">
                                <a href="{{ route('vehicles.show', $vehicle) }}"
                                   class="btn btn-outline-primary btn-sm">
                                    Détails & réservation
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-muted text-center mb-0">
                    Aucun véhicule ne correspond à votre recherche pour le moment.
                </p>
            @endforelse
        </div>

        <div class="mt-4 d-flex justify-content-center">
            <div class="d-flex justify-content-center gap-2 align-items-center">
                @if($vehicles->previousPageUrl())
                    <a href="{{ $vehicles->previousPageUrl() }}" class="btn btn-outline-primary">Précédent</a>
                @endif

                <span class="small text-muted">Page {{ $vehicles->currentPage() }} / {{ $vehicles->lastPage() }}</span>

                @if($vehicles->nextPageUrl())
                    <a href="{{ $vehicles->nextPageUrl() }}" class="btn btn-primary">Suivant</a>
                @endif
            </div>
        </div>
    </section>
</div>

@endsection
