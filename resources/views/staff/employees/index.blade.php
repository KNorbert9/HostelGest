<x-app-layout>
    <x-slot name="title">Personnel</x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">Personnel</h1>
            <p class="page-subtitle">Gestion des employés</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('staff.schedules.index') }}" class="btn-secondary">Planning</a>
            <a href="{{ route('staff.leaves.index') }}" class="btn-secondary">Congés</a>
            <a href="{{ route('staff.employees.create') }}" class="btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Nouvel employé
            </a>
        </div>
    </div>

    {{-- Departments summary --}}
    <div class="flex flex-wrap gap-2 mb-4">
        <a href="{{ route('staff.employees.index') }}"
           class="px-3 py-1.5 rounded-lg text-sm font-medium {{ !request('department') ? 'bg-hotel-600 text-white' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }}">
            Tous ({{ $totalCount }})
        </a>
        @foreach($departments as $dept)
        <a href="{{ route('staff.employees.index', ['department' => $dept->id]) }}"
           class="px-3 py-1.5 rounded-lg text-sm font-medium {{ request('department') == $dept->id ? 'bg-hotel-600 text-white' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }}">
            {{ $dept->name }} ({{ $dept->active_employees_count }})
        </a>
        @endforeach
    </div>

    {{-- Filters --}}
    <div class="card mb-4">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            @if(request('department'))
            <input type="hidden" name="department" value="{{ request('department') }}">
            @endif
            <div class="flex-1 min-w-48">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nom, matricule, poste..." class="form-input py-2">
            </div>
            <select name="contract" class="form-select py-2 w-auto" onchange="this.form.submit()">
                <option value="">Tous contrats</option>
                @foreach(['cdi'=>'CDI','cdd'=>'CDD','temporary'=>'Intérim','intern'=>'Stagiaire'] as $v=>$l)
                <option value="{{ $v }}" {{ request('contract') === $v ? 'selected' : '' }}>{{ $l }}</option>
                @endforeach
            </select>
            <select name="status" class="form-select py-2 w-auto" onchange="this.form.submit()">
                <option value="">Tous statuts</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Actifs</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactifs</option>
            </select>
            <button type="submit" class="btn-secondary">Rechercher</button>
        </form>
    </div>

    <div class="card">
        <div class="table-wrapper">
            <table class="data-table">
                <thead><tr>
                    <th>Employé</th><th>Matricule</th><th>Département</th><th>Poste</th><th>Contrat</th><th>Salaire</th><th>Statut</th><th>Actions</th>
                </tr></thead>
                <tbody>
                @forelse($employees as $emp)
                <tr>
                    <td>
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 bg-hotel-100 rounded-lg flex items-center justify-center text-hotel-700 font-bold text-sm flex-shrink-0">
                                {{ substr($emp->first_name, 0, 1) }}{{ substr($emp->last_name, 0, 1) }}
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">{{ $emp->full_name }}</p>
                                <p class="text-xs text-gray-500">Dep. {{ $emp->hire_date->format('d/m/Y') }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="font-mono text-sm text-hotel-700">{{ $emp->employee_number }}</td>
                    <td class="text-sm">{{ $emp->department->name }}</td>
                    <td class="text-sm text-gray-600">{{ $emp->position }}</td>
                    <td>
                        <span class="badge
                            @if($emp->contract_type==='cdi') badge-green
                            @elseif($emp->contract_type==='cdd') badge-blue
                            @else badge-gray @endif">
                            {{ strtoupper($emp->contract_type) }}
                        </span>
                    </td>
                    <td class="font-semibold text-sm">{{ number_format($emp->salary, 0, ',', ' ') }} FCFA</td>
                    <td>
                        <span class="badge {{ $emp->status === 'active' ? 'badge-green' : 'badge-gray' }}">
                            {{ $emp->status === 'active' ? 'Actif' : 'Inactif' }}
                        </span>
                    </td>
                    <td>
                        <div class="flex items-center gap-1">
                            <a href="{{ route('staff.employees.show', $emp) }}" class="btn-icon text-gray-500 hover:bg-gray-100">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                            <a href="{{ route('staff.employees.edit', $emp) }}" class="btn-icon text-blue-500 hover:bg-blue-50">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-10 text-gray-400">Aucun employé</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">{{ $employees->links() }}</div>
</x-app-layout>
