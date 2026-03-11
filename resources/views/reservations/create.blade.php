<x-app-layout>
    <x-slot name="title">Nouvelle réservation</x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">Nouvelle réservation</h1>
            <p class="page-subtitle">Créer une réservation</p>
        </div>
        <a href="{{ route('reservations.index') }}" class="btn-secondary">Retour</a>
    </div>

    <div class="max-w-3xl">
        <form action="{{ route('reservations.store') }}" method="POST" x-data="reservationForm()">
            @csrf
            <div class="space-y-4">
                {{-- Client --}}
                <div class="card">
                    <h3 class="card-title mb-4">Client</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="form-label">Client *</label>
                            <select name="client_id" class="form-select" required x-model="clientId">
                                <option value="">Sélectionner un client</option>
                                @foreach($clients as $client)
                                <option value="{{ $client->id }}">{{ $client->full_name }} — {{ $client->phone }}</option>
                                @endforeach
                            </select>
                            @error('client_id') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="form-label">Adultes *</label>
                            <input type="number" name="adults" value="{{ old('adults', 1) }}" min="1" class="form-input" required x-model="adults">
                        </div>
                        <div>
                            <label class="form-label">Enfants</label>
                            <input type="number" name="children" value="{{ old('children', 0) }}" min="0" class="form-input" x-model="children">
                        </div>
                    </div>
                </div>

                {{-- Dates & Chambre --}}
                <div class="card">
                    <h3 class="card-title mb-4">Dates & Chambre</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Arrivée *</label>
                            <input type="date" name="check_in_date" value="{{ old('check_in_date', today()->format('Y-m-d')) }}"
                                   class="form-input" required x-model="checkIn" @change="fetchRooms()">
                            @error('check_in_date') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="form-label">Départ *</label>
                            <input type="date" name="check_out_date" value="{{ old('check_out_date', today()->addDay()->format('Y-m-d')) }}"
                                   class="form-input" required x-model="checkOut" @change="fetchRooms()">
                            @error('check_out_date') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label class="form-label">Chambre *</label>
                            <select name="room_id" class="form-select" required x-model="roomId">
                                <option value="">Sélectionner une chambre</option>
                                @foreach($availableRooms as $room)
                                <option value="{{ $room->id }}">
                                    Ch. {{ $room->number }} — {{ $room->type->name }} — {{ number_format($room->price, 0, ',', ' ') }} FCFA/nuit
                                </option>
                                @endforeach
                            </select>
                            @error('room_id') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div x-show="checkIn && checkOut && roomId" class="mt-4 p-3 bg-hotel-50 rounded-xl text-sm text-hotel-800">
                        <p>Durée: <strong x-text="nights + ' nuit(s)'"></strong></p>
                    </div>
                </div>

                {{-- Options --}}
                <div class="card">
                    <h3 class="card-title mb-4">Options</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Source</label>
                            <select name="source" class="form-select">
                                @foreach(['direct'=>'Direct','phone'=>'Téléphone','email'=>'Email','booking'=>'Booking.com','expedia'=>'Expedia','airbnb'=>'Airbnb','other'=>'Autre'] as $v=>$l)
                                <option value="{{ $v }}" {{ old('source','direct') === $v ? 'selected' : '' }}>{{ $l }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Remise (FCFA)</label>
                            <input type="number" name="discount_amount" value="{{ old('discount_amount', 0) }}" min="0" class="form-input">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="form-label">Remarques</label>
                            <textarea name="notes" rows="3" class="form-textarea" placeholder="Demandes spéciales, préférences...">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-6">
                <a href="{{ route('reservations.index') }}" class="btn-secondary">Annuler</a>
                <button type="submit" class="btn-primary">Créer la réservation</button>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
    function reservationForm() {
        return {
            clientId: '', adults: 1, children: 0,
            checkIn: '{{ today()->format('Y-m-d') }}',
            checkOut: '{{ today()->addDay()->format('Y-m-d') }}',
            roomId: '',
            get nights() {
                if (!this.checkIn || !this.checkOut) return 0;
                const d = (new Date(this.checkOut) - new Date(this.checkIn)) / 86400000;
                return d > 0 ? d : 0;
            },
            fetchRooms() { /* Livewire handles this in production */ }
        }
    }
    </script>
    @endpush
</x-app-layout>
