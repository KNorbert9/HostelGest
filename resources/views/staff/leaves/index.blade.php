<x-app-layout>
    <x-slot name="title">Congés</x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">Demandes de congé</h1>
            <p class="page-subtitle">Gestion des absences</p>
        </div>
        <a href="{{ route('staff.leaves.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Nouvelle demande
        </a>
    </div>

    {{-- Pending requests --}}
    @if($pendingLeaves->count())
    <div class="card mb-6 border-l-4 border-l-yellow-400">
        <h3 class="card-title text-yellow-700 mb-3">
            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            {{ $pendingLeaves->count() }} demande(s) en attente
        </h3>
        @foreach($pendingLeaves as $leave)
        <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-xl mb-2">
            <div>
                <p class="font-semibold text-gray-800">{{ $leave->employee->full_name }}</p>
                <p class="text-sm text-gray-500">{{ $leave->type_label }} · {{ $leave->start_date->format('d/m/Y') }} → {{ $leave->end_date->format('d/m/Y') }} ({{ $leave->days }} jour(s))</p>
                @if($leave->reason) <p class="text-xs text-gray-400 italic">{{ $leave->reason }}</p> @endif
            </div>
            <div class="flex gap-2 flex-shrink-0">
                <form action="{{ route('staff.leaves.approve', $leave) }}" method="POST">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn-success btn-sm">Approuver</button>
                </form>
                <form action="{{ route('staff.leaves.reject', $leave) }}" method="POST">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn-danger btn-sm">Refuser</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    {{-- All requests --}}
    <div class="card">
        <div class="card-header mb-3">
            <h3 class="card-title">Historique des congés</h3>
            <form method="GET" class="flex gap-2">
                <select name="status" class="form-select py-1.5 text-sm w-auto" onchange="this.form.submit()">
                    <option value="">Tous</option>
                    @foreach(['pending'=>'En attente','approved'=>'Approuvés','rejected'=>'Refusés','cancelled'=>'Annulés'] as $v=>$l)
                    <option value="{{ $v }}" {{ request('status') === $v ? 'selected' : '' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </form>
        </div>
        <div class="table-wrapper">
            <table class="data-table">
                <thead><tr>
                    <th>Employé</th><th>Type</th><th>Du</th><th>Au</th><th>Jours</th><th>Motif</th><th>Statut</th><th>Actions</th>
                </tr></thead>
                <tbody>
                @forelse($leaves as $leave)
                <tr>
                    <td class="font-medium text-sm">{{ $leave->employee->full_name }}</td>
                    <td class="text-sm">{{ $leave->type_label }}</td>
                    <td class="text-sm">{{ $leave->start_date->format('d/m/Y') }}</td>
                    <td class="text-sm">{{ $leave->end_date->format('d/m/Y') }}</td>
                    <td class="text-center font-semibold">{{ $leave->days }}</td>
                    <td class="text-xs text-gray-500 max-w-40 truncate">{{ $leave->reason ?? '—' }}</td>
                    <td>
                        <span class="badge
                            @if($leave->status==='approved') badge-green
                            @elseif($leave->status==='rejected') badge-red
                            @elseif($leave->status==='pending') badge-yellow
                            @else badge-gray @endif">
                            {{ ['pending'=>'En attente','approved'=>'Approuvé','rejected'=>'Refusé','cancelled'=>'Annulé'][$leave->status] }}
                        </span>
                    </td>
                    <td>
                        @if($leave->status === 'pending')
                        <div class="flex gap-1">
                            <form action="{{ route('staff.leaves.approve', $leave) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn-icon text-green-600 hover:bg-green-50" title="Approuver">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                </button>
                            </form>
                            <form action="{{ route('staff.leaves.reject', $leave) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn-icon text-red-500 hover:bg-red-50" title="Refuser">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </form>
                        </div>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-10 text-gray-400">Aucune demande</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">{{ $leaves->links() }}</div>
</x-app-layout>
