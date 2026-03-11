<x-app-layout>
    <x-slot name="title">Modifier {{ $type->name }}</x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">Modifier le type</h1>
            <p class="page-subtitle">{{ $type->name }}</p>
        </div>
        <a href="{{ route('room-types.index') }}" class="btn-secondary">Retour</a>
    </div>

    <div class="max-w-2xl">
        <div class="card">

            @if($errors->any())
                <div class="alert-error mb-6">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('room-types.update', $type) }}" method="POST" class="space-y-5">
                @csrf @method('PUT')

                <div class="form-group">
                    <label class="form-label">Nom du type <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $type->name) }}"
                           class="form-input @error('name') border-red-400 @enderror" required>
                    @error('name') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="3"
                              class="form-textarea @error('description') border-red-400 @enderror"
                              placeholder="Description du type de chambre...">{{ old('description', $type->description) }}</textarea>
                    @error('description') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="form-group">
                        <label class="form-label">Capacité (personnes) <span class="text-red-500">*</span></label>
                        <input type="number" name="capacity" min="1" max="20"
                               value="{{ old('capacity', $type->capacity) }}"
                               class="form-input @error('capacity') border-red-400 @enderror" required>
                        @error('capacity') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Prix de base (FCFA) <span class="text-red-500">*</span></label>
                        <input type="number" name="base_price" min="0" step="500"
                               value="{{ old('base_price', $type->base_price) }}"
                               class="form-input @error('base_price') border-red-400 @enderror" required>
                        @error('base_price') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Équipements <span class="text-gray-400 font-normal">(séparés par virgule)</span></label>
                    <input type="text" name="amenities_str"
                           value="{{ old('amenities_str', $type->amenities ? implode(', ', $type->amenities) : '') }}"
                           class="form-input" placeholder="WiFi, TV, Climatisation, Minibar, Coffre-fort">
                    <p class="form-hint">Ex: WiFi, TV écran plat, Climatisation, Balcon</p>
                </div>

                <div class="form-group">
                    <label class="form-label">Ordre d'affichage</label>
                    <input type="number" name="sort_order" min="0"
                           value="{{ old('sort_order', $type->sort_order ?? 0) }}"
                           class="form-input w-32">
                </div>

                <div class="flex items-center gap-3">
                    <input type="checkbox" id="is_active" name="is_active" value="1"
                           class="rounded border-gray-300 text-hotel-600 focus:ring-hotel-500"
                           {{ old('is_active', $type->is_active) ? 'checked' : '' }}>
                    <label for="is_active" class="text-sm text-gray-700 cursor-pointer">Type actif</label>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="{{ route('room-types.index') }}" class="btn-secondary">Annuler</a>
                    <button type="submit" class="btn-primary">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
