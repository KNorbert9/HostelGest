<x-app-layout>
    <x-slot name="title">Demande de congé</x-slot>

    <div class="page-header">
        <div><h1 class="page-title">Nouvelle demande de congé</h1></div>
        <a href="{{ route('staff.leaves.index') }}" class="btn-secondary">Retour</a>
    </div>

    <div class="max-w-lg">
        <div class="card">
            <form action="{{ route('staff.leaves.store') }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="form-label">Employé *</label>
                        <select name="employee_id" class="form-select" required>
                            <option value="">Sélectionner</option>
                            @foreach($employees as $emp)
                            <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id || old('employee_id') == $emp->id ? 'selected' : '' }}>
                                {{ $emp->full_name }} — {{ $emp->department->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('employee_id') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">Type de congé *</label>
                        <select name="type" class="form-select" required>
                            @foreach(['annual'=>'Congé annuel','sick'=>'Congé maladie','emergency'=>'Urgence familiale','maternity'=>'Maternité','paternity'=>'Paternité','unpaid'=>'Sans solde'] as $v=>$l)
                            <option value="{{ $v }}" {{ old('type') === $v ? 'selected' : '' }}>{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="form-label">Date début *</label>
                            <input type="date" name="start_date" value="{{ old('start_date') }}" class="form-input" required>
                            @error('start_date') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="form-label">Date fin *</label>
                            <input type="date" name="end_date" value="{{ old('end_date') }}" class="form-input" required>
                        </div>
                    </div>
                    <div>
                        <label class="form-label">Motif</label>
                        <textarea name="reason" rows="3" class="form-textarea" placeholder="Justification de la demande...">{{ old('reason') }}</textarea>
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-100">
                    <a href="{{ route('staff.leaves.index') }}" class="btn-secondary">Annuler</a>
                    <button type="submit" class="btn-primary">Soumettre la demande</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
