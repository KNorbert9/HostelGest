<x-app-layout>
    <x-slot name="title">Modifier {{ $employee->full_name }}</x-slot>

    <div class="page-header">
        <div><h1 class="page-title">Modifier employé</h1></div>
        <a href="{{ route('staff.employees.show', $employee) }}" class="btn-secondary">Retour</a>
    </div>

    <div class="max-w-2xl">
        <div class="card">
            <form action="{{ route('staff.employees.update', $employee) }}" method="POST">
                @csrf @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Prénom *</label>
                        <input type="text" name="first_name" value="{{ old('first_name', $employee->first_name) }}" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Nom *</label>
                        <input type="text" name="last_name" value="{{ old('last_name', $employee->last_name) }}" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email', $employee->email) }}" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Téléphone</label>
                        <input type="tel" name="phone" value="{{ old('phone', $employee->phone) }}" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Département *</label>
                        <select name="department_id" class="form-select" required>
                            @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ old('department_id', $employee->department_id) == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Poste *</label>
                        <input type="text" name="position" value="{{ old('position', $employee->position) }}" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Type de contrat</label>
                        <select name="contract_type" class="form-select">
                            @foreach(['cdi'=>'CDI','cdd'=>'CDD','temporary'=>'Intérim','intern'=>'Stagiaire'] as $v=>$l)
                            <option value="{{ $v }}" {{ old('contract_type', $employee->contract_type) === $v ? 'selected' : '' }}>{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Salaire (FCFA)</label>
                        <input type="number" name="salary" value="{{ old('salary', $employee->salary) }}" min="0" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Statut</label>
                        <select name="status" class="form-select">
                            @foreach(['active'=>'Actif','inactive'=>'Inactif','suspended'=>'Suspendu'] as $v=>$l)
                            <option value="{{ $v }}" {{ old('status', $employee->status) === $v ? 'selected' : '' }}>{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-100">
                    <a href="{{ route('staff.employees.show', $employee) }}" class="btn-secondary">Annuler</a>
                    <button type="submit" class="btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
