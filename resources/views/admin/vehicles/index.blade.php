<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Véhicules
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <div class="mb-4 flex items-center justify-between">
                    <h1 class="text-2xl font-bold text-gray-900">Tous les véhicules</h1>

                    <a href="{{ route('admin.vehicles.create') }}"
                       class="inline-flex items-center rounded-md bg-yellow-400 px-4 py-2 text-sm font-bold text-black shadow-sm hover:bg-yellow-500">
                        + Nouveau véhicule
                    </a>
                </div>

                @if($vehicles->isEmpty())
                    <p class="text-gray-500">Aucun véhicule pour le moment.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left font-semibold text-gray-600">#</th>
                                    <th class="px-4 py-2 text-left font-semibold text-gray-600">Marque / Modèle</th>
                                    <th class="px-4 py-2 text-left font-semibold text-gray-600">Type</th>
                                    <th class="px-4 py-2 text-left font-semibold text-gray-600">Prix/jour</th>
                                    <th class="px-4 py-2 text-left font-semibold text-gray-600">Transmission</th>
                                    <th class="px-4 py-2 text-left font-semibold text-gray-600">Dispo</th>
                                    <th class="px-4 py-2 text-left font-semibold text-gray-600">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($vehicles as $v)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-2 text-gray-700">{{ $v->id }}</td>
                                        <td class="px-4 py-2">
                                            <div class="font-medium text-gray-900">
                                                {{ $v->brand }} {{ $v->model }}
                                            </div>
                                        </td>
                                        <td class="px-4 py-2 text-gray-700">
                                            {{ $v->type }}
                                        </td>
                                        <td class="px-4 py-2 text-gray-700">
                                            {{ $v->price_per_day }} €
                                        </td>
                                        <td class="px-4 py-2 text-gray-700">
                                            {{ $v->transmission }}
                                        </td>
                                        <td class="px-4 py-2">
                                            @if($v->available)
                                                <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800">
                                                    Oui
                                                </span>
                                            @else
                                                <span class="inline-flex items-center rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-medium text-red-800">
                                                    Non
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-2">
                                            <div class="flex gap-2">
                                                <a href="{{ route('admin.vehicles.edit', $v) }}"
                                                   class="inline-flex items-center rounded-md bg-yellow-400 px-3 py-1 text-xs font-bold text-black shadow-sm hover:bg-yellow-500">
                                                    Éditer
                                                </a>

                                                <form method="POST" action="{{ route('admin.vehicles.destroy', $v) }}"
                                                      onsubmit="return confirm('Supprimer ce véhicule ?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="inline-flex items-center rounded-md bg-red-600 px-3 py-1 text-xs font-semibold text-white shadow-sm hover:bg-red-700">
                                                        Supprimer
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
