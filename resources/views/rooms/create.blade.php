<x-app-layout>
    <x-slot name="title">Nouvelle chambre</x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">Nouvelle chambre</h1>
            <p class="page-subtitle">Ajouter une chambre à l'hôtel</p>
        </div>
        <a href="{{ route('rooms.index') }}" class="btn-secondary">Retour</a>
    </div>

    <div class="max-w-2xl">
        <div class="card">
            <form action="{{ route('rooms.store') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Numéro de chambre *</label>
                        <input type="text" name="number" value="{{ old('number') }}" class="form-input" required placeholder="Ex: 101">
                        @error('number') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">Type de chambre *</label>
                        <select name="room_type_id" class="form-select" required>
                            <option value="">Choisir un type</option>
                            @foreach($types as $type)
                            <option value="{{ $type->id }}" {{ old('room_type_id') == $type->id ? 'selected' : '' }}>
                                {{ $type->name }} — {{ number_format($type->base_price, 0, ',', ' ') }} FCFA
                            </option>
                            @endforeach
                        </select>
                        @error('room_type_id') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">Étage *</label>
                        <input type="number" name="floor" value="{{ old('floor', 1) }}" min="0" class="form-input" required>
                        @error('floor') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">Statut</label>
                        <select name="status" class="form-select">
                            @foreach(['available'=>'Disponible','cleaning'=>'Nettoyage','maintenance'=>'Maintenance'] as $v=>$l)
                            <option value="{{ $v }}" {{ old('status','available') === $v ? 'selected' : '' }}>{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="form-label">Prix personnalisé (FCFA) <span class="text-gray-400 font-normal">— laisser vide pour utiliser le prix du type</span></label>
                        <input type="number" name="override_price" value="{{ old('override_price') }}" min="0" class="form-input" placeholder="Prix du type utilisé par défaut">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="form-label">Notes / Caractéristiques</label>
                        <textarea name="notes" rows="3" class="form-textarea" placeholder="Vue mer, balcon, jacuzzi...">{{ old('notes') }}</textarea>
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-100">
                    <a href="{{ route('rooms.index') }}" class="btn-secondary">Annuler</a>
                    <button type="submit" class="btn-primary">Créer la chambre</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
