<x-app-layout>
    <x-slot name="title">Modifier chambre {{ $room->number }}</x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">Modifier — Chambre {{ $room->number }}</h1>
        </div>
        <a href="{{ route('rooms.show', $room) }}" class="btn-secondary">Retour</a>
    </div>

    <div class="max-w-2xl">
        <div class="card">
            <form action="{{ route('rooms.update', $room) }}" method="POST">
                @csrf @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Numéro de chambre *</label>
                        <input type="text" name="number" value="{{ old('number', $room->number) }}" class="form-input" required>
                        @error('number') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">Type de chambre *</label>
                        <select name="room_type_id" class="form-select" required>
                            @foreach($types as $type)
                            <option value="{{ $type->id }}" {{ old('room_type_id', $room->room_type_id) == $type->id ? 'selected' : '' }}>
                                {{ $type->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Étage *</label>
                        <input type="number" name="floor" value="{{ old('floor', $room->floor) }}" min="0" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Statut</label>
                        <select name="status" class="form-select">
                            @foreach(['available'=>'Disponible','occupied'=>'Occupée','cleaning'=>'Nettoyage','maintenance'=>'Maintenance'] as $v=>$l)
                            <option value="{{ $v }}" {{ old('status', $room->status) === $v ? 'selected' : '' }}>{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="form-label">Prix personnalisé (FCFA)</label>
                        <input type="number" name="override_price" value="{{ old('override_price', $room->override_price) }}" min="0" class="form-input">
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-100">
                    <a href="{{ route('rooms.show', $room) }}" class="btn-secondary">Annuler</a>
                    <button type="submit" class="btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
