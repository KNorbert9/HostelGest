<x-app-layout>
    <x-slot name="title">Nouvel employé</x-slot>

    <div class="page-header">
        <div><h1 class="page-title">Nouvel employé</h1></div>
        <a href="{{ route('staff.employees.index') }}" class="btn-secondary">Retour</a>
    </div>

    <div class="max-w-2xl">
        <div class="card">
            <form action="{{ route('staff.employees.store') }}" method="POST">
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
                    </div>
                    <div>
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Téléphone *</label>
                        <input type="tel" name="phone" value="{{ old('phone') }}" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Département *</label>
                        <select name="department_id" class="form-select" required>
                            <option value="">Sélectionner</option>
                            @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Poste *</label>
                        <input type="text" name="position" value="{{ old('position') }}" class="form-input" required placeholder="Réceptionniste, Cuisinier...">
                    </div>
                    <div>
                        <label class="form-label">Type de contrat *</label>
                        <select name="contract_type" class="form-select" required>
                            @foreach(['cdi'=>'CDI','cdd'=>'CDD','temporary'=>'Intérim','intern'=>'Stagiaire'] as $v=>$l)
                            <option value="{{ $v }}" {{ old('contract_type') === $v ? 'selected' : '' }}>{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Salaire (FCFA) *</label>
                        <input type="number" name="salary" value="{{ old('salary') }}" min="0" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Date d'embauche *</label>
                        <input type="date" name="hire_date" value="{{ old('hire_date', today()->format('Y-m-d')) }}" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Statut</label>
                        <select name="status" class="form-select">
                            <option value="active">Actif</option>
                            <option value="inactive">Inactif</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="form-label">Adresse</label>
                        <input type="text" name="address" value="{{ old('address') }}" class="form-input">
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-100">
                    <a href="{{ route('staff.employees.index') }}" class="btn-secondary">Annuler</a>
                    <button type="submit" class="btn-primary">Créer l'employé</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
