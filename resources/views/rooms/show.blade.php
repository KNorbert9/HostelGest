<x-app-layout>
    <x-slot name="title">Chambre {{ $room->number }}</x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">Chambre {{ $room->number }}</h1>
            <p class="page-subtitle">{{ $room->type->name }} · Étage {{ $room->floor }}</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('rooms.edit', $room) }}" class="btn-secondary">Modifier</a>
            <a href="{{ route('rooms.index') }}" class="btn-ghost">Retour</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Info principale --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="card">
                <h3 class="card-title mb-4">Informations</h3>
                <dl class="grid grid-cols-2 gap-4">
                    <div>
                        <dt class="text-xs text-gray-500 uppercase tracking-wide">Numéro</dt>
                        <dd class="text-2xl font-bold text-hotel-700">{{ $room->number }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-gray-500 uppercase tracking-wide">Type</dt>
                        <dd class="font-semibold">{{ $room->type->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-gray-500 uppercase tracking-wide">Étage</dt>
                        <dd class="font-semibold">{{ $room->floor }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-gray-500 uppercase tracking-wide">Capacité</dt>
                        <dd class="font-semibold">{{ $room->type->capacity }} personnes</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-gray-500 uppercase tracking-wide">Prix / nuit</dt>
                        <dd class="font-semibold text-hotel-700">{{ number_format($room->price, 0, ',', ' ') }} FCFA</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-gray-500 uppercase tracking-wide">Statut</dt>
                        <dd>
                            <span class="badge
                                @if($room->status==='available') badge-green
                                @elseif($room->status==='occupied') badge-red
                                @elseif($room->status==='cleaning') badge-yellow
                                @elseif($room->status==='maintenance') badge-orange
                                @else badge-gray @endif">
                                {{ $room->status_label }}
                            </span>
                        </dd>
                    </div>
                </dl>
                @if($room->type->amenities)
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <p class="text-xs text-gray-500 uppercase tracking-wide mb-2">Équipements</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach($room->type->amenities as $amenity)
                        <span class="px-2 py-1 bg-hotel-50 text-hotel-700 text-xs rounded-lg">{{ $amenity }}</span>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            {{-- Réservation actuelle --}}
            @if($room->currentReservation)
            <div class="card border-l-4 border-l-red-400">
                <h3 class="card-title mb-3">Réservation en cours</h3>
                <div class="flex items-start justify-between">
                    <div>
                        <p class="font-semibold text-gray-800">{{ $room->currentReservation->client->full_name }}</p>
                        <p class="text-sm text-gray-500">{{ $room->currentReservation->reservation_number }}</p>
                        <p class="text-sm mt-1">
                            Arrivée: <strong>{{ $room->currentReservation->check_in_date->format('d/m/Y') }}</strong>
                            · Départ: <strong>{{ $room->currentReservation->check_out_date->format('d/m/Y') }}</strong>
                        </p>
                    </div>
                    <a href="{{ route('reservations.show', $room->currentReservation) }}" class="btn-secondary btn-sm">Voir</a>
                </div>
            </div>
            @endif

            {{-- Historique réservations --}}
            <div class="card">
                <h3 class="card-title mb-3">Historique des réservations</h3>
                @forelse($room->reservations()->latest()->take(10)->get() as $res)
                <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                    <div>
                        <p class="text-sm font-medium">{{ $res->client->full_name }}</p>
                        <p class="text-xs text-gray-500">{{ $res->check_in_date->format('d/m/Y') }} → {{ $res->check_out_date->format('d/m/Y') }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-semibold">{{ number_format($res->total_amount, 0, ',', ' ') }} FCFA</p>
                        <span class="badge badge-sm
                            @if($res->status==='checked_out') badge-green
                            @elseif($res->status==='cancelled') badge-red
                            @else badge-blue @endif">
                            {{ $res->status_label }}
                        </span>
                    </div>
                </div>
                @empty
                <p class="text-gray-400 text-sm py-4 text-center">Aucune réservation</p>
                @endforelse
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-4">
            <div class="card">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Changer le statut</h3>
                <div class="space-y-2">
                    @foreach(['available'=>['Disponible','bg-green-500'],'cleaning'=>['Nettoyage','bg-yellow-500'],'maintenance'=>['Maintenance','bg-orange-500']] as $s=>[$l,$bg])
                    @if($room->status !== $s)
                    <form action="{{ route('rooms.status', $room) }}" method="POST">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="{{ $s }}">
                        <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 rounded-lg border border-gray-200 hover:bg-gray-50 text-sm text-left">
                            <span class="w-2 h-2 rounded-full {{ $bg }}"></span>
                            {{ $l }}
                        </button>
                    </form>
                    @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
