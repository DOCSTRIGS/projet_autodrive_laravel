<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Réservations
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <h1 class="mb-4 text-2xl font-bold text-gray-900">Toutes les réservations</h1>

                @if(session('success'))
                    <div class="mb-4 rounded-md bg-green-50 border border-green-200 px-4 py-2 text-sm text-green-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if($reservations->isEmpty())
                    <p class="text-gray-500">Aucune réservation pour le moment.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left font-semibold text-gray-600">#</th>
                                    <th class="px-4 py-2 text-left font-semibold text-gray-600">Véhicule</th>
                                    <th class="px-4 py-2 text-left font-semibold text-gray-600">Client</th>
                                    <th class="px-4 py-2 text-left font-semibold text-gray-600">Email</th>
                                    <th class="px-4 py-2 text-left font-semibold text-gray-600">Dates</th>
                                    <th class="px-4 py-2 text-left font-semibold text-gray-600">Statut</th>
                                    <th class="px-4 py-2 text-left font-semibold text-gray-600">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($reservations as $r)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-2 text-gray-700">{{ $r->id }}</td>
                                        <td class="px-4 py-2">
                                            <div class="font-medium text-gray-900">
                                                {{ $r->vehicle->brand }} {{ $r->vehicle->model }}
                                            </div>
                                            <div class="text-xs text-gray-500">
                                                ID véhicule : {{ $r->vehicle_id }}
                                            </div>
                                        </td>
                                        <td class="px-4 py-2 text-gray-700">{{ $r->full_name }}</td>
                                        <td class="px-4 py-2 text-gray-700">{{ $r->email }}</td>
                                        <td class="px-4 py-2 text-gray-700">
                                            {{ $r->start_date }} → {{ $r->end_date }}
                                        </td>
                                        <td class="px-4 py-2">
                                            @if($r->status === 'pending')
                                                <span class="inline-flex items-center rounded-full bg-yellow-100 px-2.5 py-0.5 text-xs font-medium text-yellow-800">
                                                    En attente
                                                </span>
                                            @elseif($r->status === 'confirmed')
                                                <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800">
                                                    Confirmée
                                                </span>
                                            @elseif($r->status === 'cancelled')
                                                <span class="inline-flex items-center rounded-full bg-gray-200 px-2.5 py-0.5 text-xs font-medium text-gray-700">
                                                    Annulée
                                                </span>
                                            @else
                                                <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-800">
                                                    {{ $r->status }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-2">
                                            <form method="POST" action="{{ route('admin.reservations.update', $r) }}" class="flex gap-2">
                                                @csrf
                                                @method('PATCH')

                                                {{-- Bouton CONFIRMER : vert bien visible --}}
                                                <button name="action" value="confirmed"
                                                    class="inline-flex items-center rounded-md bg-lime-400 px-4 py-1.5 text-sm font-bold text-black shadow-sm hover:bg-lime-500 border border-lime-500">
                                                    Confirmer
                                                </button>

                                                {{-- Bouton ANNULER : rouge --}}
                                                <button name="action" value="cancelled"
                                                    class="inline-flex items-center rounded-md bg-red-600 px-3 py-1 text-xs font-semibold text-white shadow-sm hover:bg-red-700">
                                                    Annuler
                                                </button>
                                            </form>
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
