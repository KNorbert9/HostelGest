<x-app-layout>
    <x-slot name="title">{{ $employee->full_name }}</x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">{{ $employee->full_name }}</h1>
            <p class="page-subtitle">{{ $employee->employee_number }} · {{ $employee->position }}</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('staff.employees.edit', $employee) }}" class="btn-secondary">Modifier</a>
            <a href="{{ route('staff.employees.index') }}" class="btn-ghost">Retour</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="space-y-4">
            <div class="card text-center">
                <div class="w-20 h-20 bg-hotel-100 rounded-2xl flex items-center justify-center text-hotel-700 font-bold text-3xl mx-auto mb-3">
                    {{ substr($employee->first_name,0,1) }}{{ substr($employee->last_name,0,1) }}
                </div>
                <h2 class="font-bold text-xl text-gray-800">{{ $employee->full_name }}</h2>
                <p class="text-sm text-gray-500">{{ $employee->position }}</p>
                <p class="text-xs text-gray-400 mb-3">{{ $employee->department->name }}</p>
                <span class="badge {{ $employee->status === 'active' ? 'badge-green' : 'badge-gray' }}">
                    {{ $employee->status === 'active' ? 'Actif' : 'Inactif' }}
                </span>
            </div>
            <div class="card">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Informations</h3>
                <dl class="space-y-2 text-sm">
                    <div><dt class="text-xs text-gray-500">Matricule</dt><dd class="font-mono font-bold text-hotel-700">{{ $employee->employee_number }}</dd></div>
                    <div><dt class="text-xs text-gray-500">Contrat</dt><dd class="font-semibold">{{ $employee->contract_label }}</dd></div>
                    <div><dt class="text-xs text-gray-500">Salaire</dt><dd class="font-semibold">{{ number_format($employee->salary, 0, ',', ' ') }} FCFA</dd></div>
                    <div><dt class="text-xs text-gray-500">Embauché le</dt><dd>{{ $employee->hire_date->format('d/m/Y') }}</dd></div>
                    @if($employee->phone)<div><dt class="text-xs text-gray-500">Téléphone</dt><dd>{{ $employee->phone }}</dd></div>@endif
                    @if($employee->email)<div><dt class="text-xs text-gray-500">Email</dt><dd>{{ $employee->email }}</dd></div>@endif
                </dl>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-4">
            {{-- Congés récents --}}
            <div class="card">
                <div class="card-header mb-3">
                    <h3 class="card-title">Congés</h3>
                    <a href="{{ route('staff.leaves.create') }}?employee_id={{ $employee->id }}" class="btn-primary btn-sm">+ Demande</a>
                </div>
                @forelse($employee->leaveRequests()->latest()->take(5)->get() as $leave)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl mb-2">
                    <div>
                        <p class="text-sm font-medium">{{ $leave->type_label }}</p>
                        <p class="text-xs text-gray-500">{{ $leave->start_date->format('d/m/Y') }} → {{ $leave->end_date->format('d/m/Y') }} ({{ $leave->days }}j)</p>
                    </div>
                    <span class="badge
                        @if($leave->status==='approved') badge-green
                        @elseif($leave->status==='rejected') badge-red
                        @else badge-yellow @endif">
                        {{ ['pending'=>'En attente','approved'=>'Approuvé','rejected'=>'Refusé','cancelled'=>'Annulé'][$leave->status] }}
                    </span>
                </div>
                @empty
                <p class="text-gray-400 text-sm py-4 text-center">Aucun congé</p>
                @endforelse
            </div>

            {{-- Planning --}}
            <div class="card">
                <h3 class="card-title mb-3">Planning de la semaine</h3>
                @php $schedules = $employee->schedules()->whereBetween('work_date', [now()->startOfWeek(), now()->endOfWeek()])->get()->keyBy(fn($s) => $s->work_date->format('Y-m-d')); @endphp
                <div class="grid grid-cols-7 gap-1 text-center text-xs">
                    @for($i = 0; $i < 7; $i++)
                    @php $day = now()->startOfWeek()->addDays($i); @endphp
                    <div class="p-2 rounded-lg {{ $day->isToday() ? 'bg-hotel-100 text-hotel-800 font-bold' : 'bg-gray-50 text-gray-600' }}">
                        <p class="font-semibold">{{ $day->locale('fr')->isoFormat('ddd') }}</p>
                        <p class="text-gray-400">{{ $day->format('d') }}</p>
                        @if(isset($schedules[$day->format('Y-m-d')]))
                        @php $s = $schedules[$day->format('Y-m-d')]; @endphp
                        <p class="text-green-700 font-medium mt-1">{{ $s->start_time->format('H:i') }}</p>
                        <p class="text-gray-400">{{ $s->end_time->format('H:i') }}</p>
                        @else
                        <p class="text-gray-300 mt-1">—</p>
                        @endif
                    </div>
                    @endfor
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
