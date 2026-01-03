<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Modifier le véhicule
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h1 class="mb-4 text-2xl font-bold text-gray-900">
                    Modifier : {{ $vehicle->brand }} {{ $vehicle->model }}
                </h1>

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

                    <div class="flex justify-end gap-2 pt-4">
                        <a href="{{ route('admin.vehicles.index') }}"
                           class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50">
                            Annuler
                        </a>
                        <button type="submit"
                                class="inline-flex items-center rounded-md bg-yellow-400 px-4 py-2 text-sm font-bold text-black shadow-sm hover:bg-yellow-500">
                            Mettre à jour
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
