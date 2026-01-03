@extends('layouts.site')

@section('title', 'Localisation - '.$vehicle->brand.' '.$vehicle->model)

@section('content')
<div class="container py-4">
    <h1 class="mb-3">Localisation du véhicule</h1>

    <p class="mb-2">
        Véhicule : <strong>{{ $vehicle->brand }} {{ $vehicle->model }}</strong>
    </p>

    @if($vehicle->latitude && $vehicle->longitude)
        <p class="mb-3">
            Coordonnées : {{ $vehicle->latitude }}, {{ $vehicle->longitude }}
        </p>

        {{-- Conteneur de la carte --}}
        <div id="map" style="height: 400px; border-radius: 12px; overflow: hidden;"></div>

        {{-- Leaflet CSS --}}
        <link rel="stylesheet"
              href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
              integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
              crossorigin=""/>

        {{-- Leaflet JS --}}
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
                integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
                crossorigin=""></script>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const lat = {{ $vehicle->latitude }};
                const lng = {{ $vehicle->longitude }};

                // Initialiser la carte
                const map = L.map('map').setView([lat, lng], 14);

                // Fond de carte OpenStreetMap
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(map);

                // Marqueur sur la position du véhicule
                L.marker([lat, lng]).addTo(map)
                    .bindPopup("{{ $vehicle->brand }} {{ $vehicle->model }}")
                    .openPopup();
            });
        </script>
    @else
        <p>Aucune coordonnée n’est encore définie pour ce véhicule.</p>
    @endif
</div>
@endsection
