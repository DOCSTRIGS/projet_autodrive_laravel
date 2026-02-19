@extends('layouts.admin')

@section('page-title', 'Modifier véhicule')
@section('page-subtitle', $vehicle->brand . ' ' . $vehicle->model)

@section('content')
    <div style="background:white; padding:18px; border-radius:10px; box-shadow: 0 4px 18px rgba(2,6,23,0.06); max-width:900px;">
        <h3 style="margin-top:0; margin-bottom:14px;">Modifier : {{ $vehicle->brand }} {{ $vehicle->model }}</h3>

                @if ($errors->any())
                    <div class="mb-4 rounded-md bg-red-50 border border-red-200 px-4 py-2 text-sm text-red-800">
                        <ul class="list-disc ms-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.vehicles.update', $vehicle) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Marque</label>
                        <input type="text" name="brand" value="{{ old('brand', $vehicle->brand) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Modèle</label>
                        <input type="text" name="model" value="{{ old('model', $vehicle->model) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Type</label>
                        <input type="text" name="type" value="{{ old('type', $vehicle->type) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                               placeholder="Luxe, Economique, SUV, Utilitaire...">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Prix / jour (€)</label>
                            <input type="number" step="0.01" name="price_per_day"
                                   value="{{ old('price_per_day', $vehicle->price_per_day) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Transmission</label>
                            <input type="text" name="transmission"
                                   value="{{ old('transmission', $vehicle->transmission) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                   placeholder="Manuelle, Automatique...">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Places</label>
                            <input type="number" name="seats" value="{{ old('seats', $vehicle->seats) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Disponible</label>
                        <select name="available"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <option value="1" {{ old('available', $vehicle->available) ? 'selected' : '' }}>Oui</option>
                            <option value="0" {{ old('available', $vehicle->available) == 0 ? 'selected' : '' }}>Non</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Image (chemin)</label>
                        <input type="text" name="image" value="{{ old('image', $vehicle->image) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea name="description" rows="3"
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('description', $vehicle->description) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Latitude</label>
                            <input type="text" name="latitude" value="{{ old('latitude', $vehicle->latitude) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Longitude</label>
                            <input type="text" name="longitude" value="{{ old('longitude', $vehicle->longitude) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                    </div>

                    <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:18px;">
                        <a href="{{ route('admin.vehicles.index') }}" style="background:#fff; border:1px solid #e6eef8; padding:10px 14px; border-radius:8px; text-decoration:none; color:#475569;">Annuler</a>
                        <button type="submit" style="background:#f59e0b; color:#000; padding:10px 14px; border-radius:8px; border:none; font-weight:700;">Mettre à jour</button>
                    </div>
                </form>
    </div>

@endsection
