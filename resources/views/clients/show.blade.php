<x-app-layout>
    <x-slot name="title">{{ $client->full_name }}</x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">{{ $client->full_name }}</h1>
            <p class="page-subtitle">Profil client</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('clients.edit', $client) }}" class="btn-secondary">Modifier</a>
            <a href="{{ route('reservations.create') }}?client_id={{ $client->id }}" class="btn-primary">Nouvelle réservation</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Profil --}}
        <div class="space-y-4">
            <div class="card text-center">
                <div class="w-20 h-20 bg-hotel-100 rounded-2xl flex items-center justify-center text-hotel-700 font-bold text-3xl mx-auto mb-3">
                    {{ $client->initials }}
                </div>
                <h2 class="font-bold text-xl text-gray-800">{{ $client->full_name }}</h2>
                <p class="text-sm text-gray-500 mb-3">{{ $client->nationality ?? '' }}</p>
                <span class="badge badge-lg
                    @if($client->status==='vip') badge-gold
                    @elseif($client->status==='active') badge-green
                    @else badge-red @endif">
                    {{ $client->status === 'vip' ? '⭐ VIP' : ($client->status === 'active' ? 'Actif' : 'Blacklisté') }}
                </span>
            </div>
            <div class="card">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Coordonnées</h3>
                <div class="space-y-2 text-sm text-gray-600">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        {{ $client->phone }}
                    </div>
                    @if($client->email)
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        {{ $client->email }}
                    </div>
                    @endif
                    @if($client->id_type)
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0"/></svg>
                        {{ strtoupper($client->id_type) }}: {{ $client->id_number }}
                    </div>
                    @endif
                </div>
            </div>
            <div class="card">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Statistiques</h3>
                <div class="grid grid-cols-2 gap-3">
                    <div class="text-center p-3 bg-hotel-50 rounded-xl">
                        <p class="text-2xl font-bold text-hotel-700">{{ $client->stays_count }}</p>
                        <p class="text-xs text-gray-500">Séjours</p>
                    </div>
                    <div class="text-center p-3 bg-green-50 rounded-xl">
                        <p class="text-lg font-bold text-green-700">{{ number_format($client->total_spent/1000, 0) }}k</p>
                        <p class="text-xs text-gray-500">FCFA dépensés</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Réservations --}}
        <div class="lg:col-span-2">
            <div class="card">
                <div class="card-header mb-4">
                    <h3 class="card-title">Historique des séjours</h3>
                    <a href="{{ route('reservations.create') }}?client_id={{ $client->id }}" class="btn-primary btn-sm">+ Réserver</a>
                </div>
                @forelse($client->reservations()->with('room.type')->latest()->get() as $res)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl mb-2 hover:bg-gray-100 transition-colors">
                    <div>
                        <p class="font-semibold text-sm">{{ $res->reservation_number }}</p>
                        <p class="text-xs text-gray-500">
                            Ch. {{ $res->room->number }} · {{ $res->check_in_date->format('d/m/Y') }} → {{ $res->check_out_date->format('d/m/Y') }}
                            · {{ $res->total_nights }} nuit(s)
                        </p>
                    </div>
                    <div class="text-right flex items-center gap-3">
                        <div>
                            <p class="font-bold text-sm">{{ number_format($res->total_amount, 0, ',', ' ') }} FCFA</p>
                            <span class="badge badge-sm
                                @if($res->status==='checked_out') badge-green
                                @elseif($res->status==='checked_in') badge-green
                                @elseif($res->status==='cancelled') badge-red
                                @else badge-blue @endif">
                                {{ $res->status_label }}
                            </span>
                        </div>
                        <a href="{{ route('reservations.show', $res) }}" class="btn-icon text-gray-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>
                @empty
                <div class="empty-state py-8"><p class="empty-title">Aucun séjour enregistré</p></div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
