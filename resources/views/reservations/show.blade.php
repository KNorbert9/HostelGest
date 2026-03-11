<x-app-layout>
    <x-slot name="title">Réservation {{ $reservation->reservation_number }}</x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">{{ $reservation->reservation_number }}</h1>
            <p class="page-subtitle">{{ $reservation->client->full_name }} · Ch. {{ $reservation->room->number }}</p>
        </div>
        <div class="flex items-center gap-3">
            @if($reservation->status === 'confirmed')
            <form action="{{ route('reservations.checkin', $reservation) }}" method="POST" class="inline">
                @csrf @method('PATCH')
                <button type="submit" class="btn-success">Check-in</button>
            </form>
            @endif
            @if($reservation->status === 'checked_in')
            <a href="{{ route('reservations.checkout', $reservation) }}" class="btn-primary">Check-out</a>
            @endif
            @if(in_array($reservation->status, ['pending','confirmed']))
            <form action="{{ route('reservations.cancel', $reservation) }}" method="POST" class="inline"
                  onsubmit="return confirm('Annuler cette réservation ?')">
                @csrf @method('PATCH')
                <button type="submit" class="btn-danger">Annuler</button>
            </form>
            @endif
            <a href="{{ route('reservations.index') }}" class="btn-ghost">Retour</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Details --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="card">
                <h3 class="card-title mb-4">Détails de la réservation</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Statut</p>
                        <span class="badge badge-lg
                            @if($reservation->status==='pending') badge-yellow
                            @elseif($reservation->status==='confirmed') badge-blue
                            @elseif($reservation->status==='checked_in') badge-green
                            @elseif($reservation->status==='checked_out') badge-gray
                            @elseif($reservation->status==='cancelled') badge-red
                            @else badge-gray @endif mt-1">
                            {{ $reservation->status_label }}
                        </span>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Source</p>
                        <p class="font-semibold capitalize mt-1">{{ $reservation->source ?? 'Direct' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Arrivée prévue</p>
                        <p class="font-semibold mt-1">{{ $reservation->check_in_date->format('d/m/Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Départ prévu</p>
                        <p class="font-semibold mt-1">{{ $reservation->check_out_date->format('d/m/Y') }}</p>
                    </div>
                    @if($reservation->actual_check_in)
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Arrivée réelle</p>
                        <p class="font-semibold mt-1 text-green-700">{{ $reservation->actual_check_in->format('d/m/Y H:i') }}</p>
                    </div>
                    @endif
                    @if($reservation->actual_check_out)
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Départ réel</p>
                        <p class="font-semibold mt-1 text-blue-700">{{ $reservation->actual_check_out->format('d/m/Y H:i') }}</p>
                    </div>
                    @endif
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Durée</p>
                        <p class="font-semibold mt-1">{{ $reservation->total_nights }} nuit(s)</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Occupants</p>
                        <p class="font-semibold mt-1">{{ $reservation->adults }} adulte(s), {{ $reservation->children }} enfant(s)</p>
                    </div>
                </div>
            </div>

            {{-- Chambre --}}
            <div class="card">
                <h3 class="card-title mb-3">Chambre</h3>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-hotel-700">{{ $reservation->room->number }}</p>
                        <p class="text-sm text-gray-500">{{ $reservation->room->type->name }} · Étage {{ $reservation->room->floor }}</p>
                    </div>
                    <a href="{{ route('rooms.show', $reservation->room) }}" class="btn-secondary btn-sm">Voir chambre</a>
                </div>
            </div>

            {{-- Factures --}}
            @if($reservation->invoices->count())
            <div class="card">
                <div class="card-header mb-3">
                    <h3 class="card-title">Factures</h3>
                </div>
                @foreach($reservation->invoices as $invoice)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                    <div>
                        <p class="font-semibold">{{ $invoice->invoice_number }}</p>
                        <p class="text-sm text-gray-500">{{ number_format($invoice->total_amount, 0, ',', ' ') }} FCFA</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="badge
                            @if($invoice->status==='paid') badge-green
                            @elseif($invoice->status==='partial') badge-yellow
                            @else badge-red @endif">
                            {{ $invoice->status_label }}
                        </span>
                        <a href="{{ route('invoices.show', $invoice) }}" class="btn-secondary btn-sm">Voir</a>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>

        {{-- Client sidebar --}}
        <div class="space-y-4">
            <div class="card">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Client</h3>
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-12 h-12 bg-hotel-100 rounded-xl flex items-center justify-center text-hotel-700 font-bold text-lg">
                        {{ $reservation->client->initials }}
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800">{{ $reservation->client->full_name }}</p>
                        <p class="text-sm text-gray-500">{{ $reservation->client->nationality ?? '' }}</p>
                    </div>
                </div>
                <div class="space-y-1 text-sm text-gray-600">
                    <p>📞 {{ $reservation->client->phone }}</p>
                    @if($reservation->client->email)
                    <p>✉️ {{ $reservation->client->email }}</p>
                    @endif
                </div>
                <a href="{{ route('clients.show', $reservation->client) }}" class="btn-secondary btn-sm w-full mt-3 justify-center">
                    Voir le profil
                </a>
            </div>

            <div class="card">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Montant</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Chambre ({{ $reservation->total_nights }}n × {{ number_format($reservation->room_price_per_night, 0, ',', ' ') }})</span>
                        <span class="font-medium">{{ number_format($reservation->subtotal, 0, ',', ' ') }}</span>
                    </div>
                    @if($reservation->discount_amount > 0)
                    <div class="flex justify-between text-green-600">
                        <span>Remise</span>
                        <span>-{{ number_format($reservation->discount_amount, 0, ',', ' ') }}</span>
                    </div>
                    @endif
                    <div class="flex justify-between text-gray-500">
                        <span>TVA (18%)</span>
                        <span>{{ number_format($reservation->tax_amount, 0, ',', ' ') }}</span>
                    </div>
                    <div class="flex justify-between font-bold text-gray-900 border-t pt-2">
                        <span>Total</span>
                        <span>{{ number_format($reservation->total_amount, 0, ',', ' ') }} FCFA</span>
                    </div>
                    @if($reservation->deposit_amount > 0)
                    <div class="flex justify-between text-hotel-600">
                        <span>Acompte versé</span>
                        <span>{{ number_format($reservation->deposit_amount, 0, ',', ' ') }} FCFA</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
