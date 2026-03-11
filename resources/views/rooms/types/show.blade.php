<x-app-layout>
    <x-slot name="title">{{ $type->name }}</x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">{{ $type->name }}</h1>
            <p class="page-subtitle">Détail du type de chambre</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('room-types.edit', $type) }}" class="btn-secondary">Modifier</a>
            <a href="{{ route('room-types.index') }}" class="btn-secondary">Retour</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
            <div class="card mb-6">
                <h3 class="card-title mb-4">Informations</h3>
                <dl class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <dt class="text-gray-500">Nom</dt>
                        <dd class="font-semibold text-gray-800 mt-0.5">{{ $type->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Capacité</dt>
                        <dd class="font-semibold text-gray-800 mt-0.5">{{ $type->capacity }} personne(s)</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Prix de base</dt>
                        <dd class="font-bold text-hotel-700 text-lg mt-0.5">{{ number_format($type->base_price, 0, ',', ' ') }} FCFA<span class="text-xs text-gray-400 font-normal"> / nuit</span></dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Statut</dt>
                        <dd class="mt-0.5">
                            <span class="badge {{ $type->is_active ? 'badge-green' : 'badge-red' }}">
                                {{ $type->is_active ? 'Actif' : 'Inactif' }}
                            </span>
                        </dd>
                    </div>
                    @if($type->description)
                    <div class="col-span-2">
                        <dt class="text-gray-500">Description</dt>
                        <dd class="text-gray-700 mt-0.5">{{ $type->description }}</dd>
                    </div>
                    @endif
                    @if($type->amenities)
                    <div class="col-span-2">
                        <dt class="text-gray-500 mb-2">Équipements</dt>
                        <dd class="flex flex-wrap gap-1.5">
                            @foreach($type->amenities as $amenity)
                            <span class="px-2.5 py-1 bg-hotel-50 text-hotel-700 text-xs font-medium rounded-lg border border-hotel-100">
                                {{ $amenity }}
                            </span>
                            @endforeach
                        </dd>
                    </div>
                    @endif
                </dl>
            </div>

            <div class="card">
                <h3 class="card-title mb-4">Chambres de ce type ({{ $type->rooms->count() }})</h3>
                @forelse($type->rooms as $room)
                <div class="flex items-center justify-between py-2.5 border-b border-gray-50 last:border-0">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-hotel-100 rounded-lg flex items-center justify-center font-bold text-hotel-700 text-sm">
                            {{ $room->number }}
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-800">Chambre {{ $room->number }}</p>
                            <p class="text-xs text-gray-500">Étage {{ $room->floor }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        @if($room->override_price)
                        <span class="text-xs text-gray-500">{{ number_format($room->override_price, 0, ',', ' ') }} FCFA</span>
                        @endif
                        <span class="badge
                            @if($room->status === 'available') badge-green
                            @elseif($room->status === 'occupied') badge-red
                            @elseif($room->status === 'cleaning') badge-yellow
                            @elseif($room->status === 'maintenance') badge-orange
                            @else badge-blue @endif">
                            {{ ['available'=>'Libre','occupied'=>'Occupée','cleaning'=>'Nettoyage','maintenance'=>'Maintenance','reserved'=>'Réservée'][$room->status] ?? $room->status }}
                        </span>
                        <a href="{{ route('rooms.show', $room) }}" class="btn-icon text-gray-400 hover:bg-gray-100">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>
                @empty
                <p class="text-gray-400 text-sm py-4 text-center">Aucune chambre de ce type</p>
                @endforelse
            </div>
        </div>

        <div>
            <div class="card">
                <h3 class="text-sm font-semibold text-gray-700 mb-4">Statistiques</h3>
                <dl class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Total chambres</dt>
                        <dd class="font-bold text-gray-800">{{ $type->rooms->count() }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Disponibles</dt>
                        <dd class="font-bold text-green-600">{{ $type->rooms->where('status','available')->count() }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Occupées</dt>
                        <dd class="font-bold text-red-600">{{ $type->rooms->where('status','occupied')->count() }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Ordre affichage</dt>
                        <dd class="font-medium text-gray-700">{{ $type->sort_order ?? 0 }}</dd>
                    </div>
                </dl>
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <form action="{{ route('room-types.destroy', $type) }}" method="POST"
                          onsubmit="return confirm('Désactiver ce type ?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-danger w-full justify-center text-sm">
                            Désactiver ce type
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
