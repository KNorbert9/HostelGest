<x-app-layout>
    <x-slot name="title">Nouvel article</x-slot>

    <div class="page-header">
        <div><h1 class="page-title">Nouvel article de stock</h1></div>
        <a href="{{ route('stock.index') }}" class="btn-secondary">Retour</a>
    </div>

    <div class="max-w-2xl">
        <div class="card">
            <form action="{{ route('stock.store') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="form-label">Nom de l'article *</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-input" required placeholder="Eau minérale 1.5L">
                        @error('name') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">Référence</label>
                        <input type="text" name="reference" value="{{ old('reference') }}" class="form-input" placeholder="REF-001">
                    </div>
                    <div>
                        <label class="form-label">Unité *</label>
                        <select name="unit" class="form-select" required>
                            @foreach(['pièce','bouteille','carton','kg','litre','pack','sachet','rouleau'] as $u)
                            <option value="{{ $u }}" {{ old('unit') === $u ? 'selected' : '' }}>{{ ucfirst($u) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Catégorie *</label>
                        <select name="stock_category_id" class="form-select" required>
                            <option value="">Sélectionner</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('stock_category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Fournisseur</label>
                        <select name="supplier_id" class="form-select">
                            <option value="">—</option>
                            @foreach($suppliers as $sup)
                            <option value="{{ $sup->id }}" {{ old('supplier_id') == $sup->id ? 'selected' : '' }}>{{ $sup->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Stock initial *</label>
                        <input type="number" name="current_stock" value="{{ old('current_stock', 0) }}" min="0" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Stock minimum *</label>
                        <input type="number" name="minimum_stock" value="{{ old('minimum_stock', 5) }}" min="0" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Prix unitaire (FCFA)</label>
                        <input type="number" name="unit_price" value="{{ old('unit_price', 0) }}" min="0" class="form-input">
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-100">
                    <a href="{{ route('stock.index') }}" class="btn-secondary">Annuler</a>
                    <button type="submit" class="btn-primary">Créer l'article</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
