@extends('layouts.site')

@section('title', 'Véhicules - AutoDrive')

@section('content')

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        background: #f8fafc;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* HERO SECTION */
    .vehicles-hero {
        background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 50%, #1e40af 100%);
        padding: 60px 20px;
        color: white;
        text-align: center;
        margin-bottom: 50px;
        position: relative;
        overflow: hidden;
    }

    .vehicles-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle at 20% 50%, rgba(255,255,255,0.1) 0%, transparent 50%);
        pointer-events: none;
    }

    .vehicles-hero-content {
        position: relative;
        z-index: 1;
        max-width: 900px;
        margin: 0 auto;
    }

    .vehicles-hero h1 {
        font-size: 3rem;
        font-weight: 900;
        margin-bottom: 15px;
        letter-spacing: -0.02em;
    }

    .vehicles-hero p {
        font-size: 1.1rem;
        opacity: 0.95;
    }

    /* MAIN CONTAINER */
    .vehicles-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 20px;
    }

    /* FILTERS BAR */
    .filters-bar {
        background: white;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 40px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: 1px solid #e2e8f0;
    }

    .filters-bar form {
        display: flex;
        gap: 15px;
        align-items: flex-end;
        flex-wrap: wrap;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
        flex: 1;
        min-width: 150px;
    }

    .filter-group label {
        font-size: 0.85rem;
        font-weight: 600;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .filter-group input,
    .filter-group select {
        padding: 12px 15px;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.95rem;
        background: white;
        transition: all 0.25s ease;
        font-family: inherit;
    }

    .filter-group input:focus,
    .filter-group select:focus {
        outline: none;
        border-color: #1d4ed8;
        box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.1);
        background: white;
    }

    .filter-checkbox {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 12px;
    }

    .filter-checkbox input {
        width: 18px;
        height: 18px;
        cursor: pointer;
    }

    .filter-checkbox label {
        margin-bottom: 0;
        text-transform: none;
        font-weight: 500;
        font-size: 0.9rem;
        cursor: pointer;
    }

    .filter-actions {
        display: flex;
        gap: 10px;
        margin-top: 15px;
    }

    .btn-filter-search {
        background: linear-gradient(135deg, #1d4ed8, #2563eb);
        color: white;
        border: none;
        padding: 12px 28px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.25s ease;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .btn-filter-search:hover {
        background: linear-gradient(135deg, #1e40af, #1d4ed8);
        box-shadow: 0 6px 20px rgba(29, 78, 216, 0.25);
        transform: translateY(-2px);
    }

    .btn-filter-reset {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
        padding: 12px 28px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.25s ease;
        text-decoration: none;
        display: inline-block;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .btn-filter-reset:hover {
        background: #e2e8f0;
        border-color: #94a3b8;
    }

    /* CATEGORIES SECTION */
    .categories-section {
        margin-bottom: 50px;
    }

    .section-title {
        font-size: 1.4rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .section-title::before {
        content: '🚗';
        font-size: 1.5rem;
    }

    .categories-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 15px;
    }

    .category-item {
        background: white;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        color: #475569;
        font-weight: 600;
    }

    .category-item:hover {
        border-color: #1d4ed8;
        background: #eff6ff;
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(29, 78, 216, 0.15);
    }

    .category-item.active {
        background: linear-gradient(135deg, #1d4ed8, #2563eb);
        color: white;
        border-color: #2563eb;
        box-shadow: 0 8px 20px rgba(29, 78, 216, 0.25);
    }

    /* VEHICLES SECTION */
    .vehicles-list {
        margin-bottom: 50px;
    }

    .vehicles-count {
        font-size: 0.95rem;
        color: #64748b;
        margin-bottom: 25px;
    }

    .vehicles-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 25px;
    }

    .vehicle-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        border: 1px solid #f1f5f9;
    }

    .vehicle-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
    }

    .vehicle-image {
        width: 100%;
        height: 200px;
        background: linear-gradient(135deg, #dbeafe 0%, #eff6ff 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        position: relative;
    }

    .vehicle-image img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 15px;
        transition: transform 0.3s ease;
    }

    .vehicle-card:hover .vehicle-image img {
        transform: scale(1.05);
    }

    .vehicle-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        background: #10b981;
        color: white;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .vehicle-badge.unavailable {
        background: #ef4444;
    }

    .vehicle-info {
        padding: 20px;
    }

    .vehicle-header {
        display: flex;
        justify-content: space-between;
        align-items: start;
        margin-bottom: 12px;
    }

    .vehicle-name {
        font-size: 1.1rem;
        font-weight: 700;
        color: #0f172a;
    }

    .vehicle-specs {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        font-size: 0.85rem;
        color: #64748b;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #f1f5f9;
    }

    .spec {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .vehicle-price {
        font-size: 1.4rem;
        font-weight: 800;
        color: #1d4ed8;
        margin-bottom: 12px;
    }

    .vehicle-price-label {
        font-size: 0.75rem;
        color: #94a3b8;
        font-weight: 500;
    }

    .vehicle-actions {
        display: flex;
        gap: 10px;
    }

    .btn-view-details {
        flex: 1;
        background: linear-gradient(135deg, #1d4ed8, #2563eb);
        color: white;
        border: none;
        padding: 10px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.85rem;
        cursor: pointer;
        transition: all 0.25s ease;
        text-decoration: none;
        text-align: center;
    }

    .btn-view-details:hover {
        background: linear-gradient(135deg, #1e40af, #1d4ed8);
        box-shadow: 0 4px 12px rgba(29, 78, 216, 0.25);
    }

    .btn-favorite {
        width: 40px;
        height: 40px;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 1.2rem;
        cursor: pointer;
        transition: all 0.25s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .btn-favorite:hover {
        background: #ffebee;
        border-color: #ef4444;
    }

    /* PAGINATION */
    .pagination-section {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 15px;
        margin-top: 50px;
        padding-top: 30px;
        border-top: 1px solid #e2e8f0;
    }

    .btn-pagination {
        background: white;
        border: 1px solid #e2e8f0;
        padding: 10px 16px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.25s ease;
        text-decoration: none;
        color: #1d4ed8;
    }

    .btn-pagination:hover {
        background: #eff6ff;
        border-color: #1d4ed8;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .vehicles-hero {
            padding: 40px 20px;
        }

        .vehicles-hero h1 {
            font-size: 2rem;
        }

        .filters-bar form {
            flex-direction: column;
        }

        .filter-group {
            width: 100%;
        }

        .filter-actions {
            width: 100%;
        }

        .btn-filter-search,
        .btn-filter-reset {
            flex: 1;
        }

        .vehicles-grid {
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 15px;
        }

        .section-title {
            font-size: 1.2rem;
        }

        .categories-grid {
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        }
    }

    @media (max-width: 480px) {
        .vehicles-hero h1 {
            font-size: 1.5rem;
        }

        .vehicles-grid {
            grid-template-columns: 1fr;
        }

        .vehicle-image {
            height: 150px;
        }

        .categories-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>

<!-- HERO SECTION -->
<div class="vehicles-hero">
    <div class="vehicles-hero-content">
        <h1>Trouvez votre véhicule idéal</h1>
        <p>Sélectionnez parmi notre large gamme de véhicules premium</p>
    </div>
</div>

<!-- MAIN CONTAINER -->
<div class="vehicles-container">
    <!-- FILTERS BAR -->
    <div class="filters-bar">
        <form method="GET" action="{{ route('vehicles.index') }}">
            <div class="filter-group">
                <label>Type</label>
                <select name="type">
                    <option value="">Tous</option>
                    @foreach($types as $t)
                        <option value="{{ $t }}" {{ request('type') == $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                </select>
            </div>

            <div class="filter-group">
                <label>Prix Min (XOF)</label>
                <input type="number" name="price_min" value="{{ request('price_min') }}" placeholder="30000">
            </div>

            <div class="filter-group">
                <label>Prix Max (XOF)</label>
                <input type="number" name="price_max" value="{{ request('price_max') }}" placeholder="120000">
            </div>

            <div class="filter-group">
                <label>Transmission</label>
                <select name="transmission">
                    <option value="">Toutes</option>
                    <option value="Manuelle" {{ request('transmission') == 'Manuelle' ? 'selected' : '' }}>Manuelle</option>
                    <option value="Automatique" {{ request('transmission') == 'Automatique' ? 'selected' : '' }}>Automatique</option>
                </select>
            </div>

            <div class="filter-checkbox">
                <input type="checkbox" name="available_only" value="1" id="available_only" {{ request('available_only') ? 'checked' : '' }}>
                <label for="available_only">Disponibles</label>
            </div>

            <div class="filter-actions" style="margin-left: auto;">
                <button type="submit" class="btn-filter-search">🔍 Rechercher</button>
                @if(request('type') || request('price_min') || request('price_max') || request('transmission') || request('available_only'))
                    <a href="{{ route('vehicles.index') }}" class="btn-filter-reset">↻ Réinitialiser</a>
                @endif
            </div>
        </form>
    </div>

    <!-- CATEGORIES -->
    <div class="categories-section">
        <h2 class="section-title">Catégories</h2>
        <div class="categories-grid">
            <a href="{{ route('vehicles.index') }}" class="category-item {{ !request('type') ? 'active' : '' }}">
                ⭐ Tous
            </a>
            @foreach($types as $t)
                <a href="{{ route('vehicles.byType', ['type' => $t]) }}" class="category-item {{ request('type') == $t ? 'active' : '' }}">
                    🚗 {{ $t }}
                </a>
            @endforeach
        </div>
    </div>

    <!-- VEHICLES LIST -->
    <div class="vehicles-list">
        <div class="vehicles-count">
            Affichage {{ count($vehicles) }} véhicule(s)
        </div>

        <div class="vehicles-grid">
            @forelse($vehicles as $vehicle)
                <div class="vehicle-card">
                    <div class="vehicle-image">
                        <a href="{{ route('vehicles.show', $vehicle->id) }}">
                            @if($vehicle->image)
                                <img src="{{ $vehicle->image }}" alt="{{ $vehicle->brand }} {{ $vehicle->model }}">
                            @else
                                <img src="/images/vehicles/placeholder.jpg" alt="Placeholder">
                            @endif
                        </a>
                        <div class="vehicle-badge {{ !$vehicle->available ? 'unavailable' : '' }}">
                            {{ $vehicle->available ? '✓ Disponible' : 'Indisponible' }}
                        </div>
                    </div>

                    <div class="vehicle-info">
                        <div class="vehicle-header">
                            <div class="vehicle-name">{{ $vehicle->brand }} {{ $vehicle->model }}</div>
                        </div>

                        <div class="vehicle-specs">
                            <span class="spec">{{ $vehicle->type }}</span>
                            <span class="spec">{{ $vehicle->transmission }}</span>
                            <span class="spec">{{ $vehicle->seats }} places</span>
                        </div>

                        <div class="vehicle-price">
                            {{ number_format(\App\Support\Currency::eurToXof($vehicle->price_per_day), 0, ',', ' ') }} XOF
                            <div class="vehicle-price-label">par jour</div>
                        </div>

                        <div class="vehicle-actions">
                            <a href="{{ route('vehicles.show', $vehicle->id) }}" class="btn-view-details">Voir détails</a>
                            <button class="btn-favorite" title="Ajouter aux favoris">♡</button>
                        </div>
                    </div>
                </div>
            @empty
                <div style="grid-column: 1/-1; text-align: center; padding: 50px; color: #94a3b8;">
                    <p>Aucun véhicule trouvé</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- PAGINATION -->
    @if($vehicles->hasPages())
        <div class="pagination-section">
            @if($vehicles->onFirstPage())
                <span style="color: #cbd5e1;">← Précédent</span>
            @else
                <a href="{{ $vehicles->previousPageUrl() }}" class="btn-pagination">← Précédent</a>
            @endif

            <span style="color: #64748b; font-weight: 600;">Page {{ $vehicles->currentPage() }} / {{ $vehicles->lastPage() }}</span>

            @if($vehicles->hasMorePages())
                <a href="{{ $vehicles->nextPageUrl() }}" class="btn-pagination">Suivant →</a>
            @else
                <span style="color: #cbd5e1;">Suivant →</span>
            @endif
        </div>
    @endif
</div>

@endsection
