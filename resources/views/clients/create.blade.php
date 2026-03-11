<x-app-layout>
    <x-slot name="title">Nouveau client</x-slot>

    <div class="page-header">
        <div><h1 class="page-title">Nouveau client</h1></div>
        <a href="{{ route('clients.index') }}" class="btn-secondary">Retour</a>
    </div>

    <div class="max-w-2xl">
        <div class="card">
            <form action="{{ route('clients.store') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Prénom *</label>
                        <input type="text" name="first_name" value="{{ old('first_name') }}" class="form-input" required>
                        @error('first_name') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">Nom *</label>
                        <input type="text" name="last_name" value="{{ old('last_name') }}" class="form-input" required>
                        @error('last_name') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">Téléphone *</label>
                        <input type="tel" name="phone" value="{{ old('phone') }}" class="form-input" required>
                        @error('phone') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Nationalité</label>
                        <input type="text" name="nationality" value="{{ old('nationality') }}" class="form-input" placeholder="Ivoirien">
                    </div>
                    <div>
                        <label class="form-label">Type *</label>
                        <select name="type" class="form-select" required>
                            <option value="individual" {{ old('type','individual') === 'individual' ? 'selected' : '' }}>Particulier</option>
                            <option value="corporate" {{ old('type') === 'corporate' ? 'selected' : '' }}>Entreprise</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Type de pièce d'identité</label>
                        <select name="id_type" class="form-select">
                            <option value="">—</option>
                            @foreach(['passport'=>'Passeport','id_card'=>"Carte d'identité",'driving_license'=>'Permis de conduire','residence_permit'=>'Titre de séjour'] as $v=>$l)
                            <option value="{{ $v }}" {{ old('id_type') === $v ? 'selected' : '' }}>{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Numéro de pièce</label>
                        <input type="text" name="id_number" value="{{ old('id_number') }}" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Statut</label>
                        <select name="status" class="form-select">
                            <option value="active">Actif</option>
                            <option value="vip">VIP</option>
                            <option value="blacklisted">Liste noire</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2" x-data="{type: '{{ old('type','individual') }}'}" x-show="type === 'corporate'">
                        <label class="form-label">Entreprise</label>
                        <input type="text" name="company_name" value="{{ old('company_name') }}" class="form-input">
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-100">
                    <a href="{{ route('clients.index') }}" class="btn-secondary">Annuler</a>
                    <button type="submit" class="btn-primary">Créer le client</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
