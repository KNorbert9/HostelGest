<x-app-layout>
    <x-slot name="title">Planning</x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">Planning du personnel</h1>
            <p class="page-subtitle">Semaine du {{ $weekStart->locale('fr')->isoFormat('D MMMM') }} au {{ $weekEnd->locale('fr')->isoFormat('D MMMM YYYY') }}</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('staff.schedules.index', ['week' => $weekStart->clone()->subWeek()->format('Y-m-d')]) }}" class="btn-secondary">← Semaine préc.</a>
            <a href="{{ route('staff.schedules.index') }}" class="btn-ghost text-sm">Aujourd'hui</a>
            <a href="{{ route('staff.schedules.index', ['week' => $weekStart->clone()->addWeek()->format('Y-m-d')]) }}" class="btn-secondary">Semaine suiv. →</a>
        </div>
    </div>

    <div class="card overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100">
                    <th class="text-left py-3 px-4 font-semibold text-gray-700 w-40">Employé</th>
                    @for($i = 0; $i < 7; $i++)
                    @php $day = $weekStart->clone()->addDays($i); @endphp
                    <th class="text-center py-3 px-2 min-w-24 {{ $day->isToday() ? 'bg-hotel-50 text-hotel-700' : 'text-gray-500' }}">
                        <p class="font-semibold">{{ $day->locale('fr')->isoFormat('ddd') }}</p>
                        <p class="text-xs {{ $day->isToday() ? 'text-hotel-600' : 'text-gray-400' }}">{{ $day->format('d/m') }}</p>
                    </th>
                    @endfor
                    <th class="text-center py-3 px-2 text-gray-500">Total h.</th>
                </tr>
            </thead>
            <tbody>
                @foreach($employees as $emp)
                @php $empSchedules = $schedules->get($emp->id, collect())->keyBy(fn($s) => $s->work_date->format('Y-m-d')); @endphp
                <tr class="border-b border-gray-50 hover:bg-gray-50">
                    <td class="py-3 px-4">
                        <p class="font-medium text-gray-800">{{ $emp->full_name }}</p>
                        <p class="text-xs text-gray-500">{{ $emp->position }}</p>
                    </td>
                    @php $totalHours = 0; @endphp
                    @for($i = 0; $i < 7; $i++)
                    @php $day = $weekStart->clone()->addDays($i); $dayKey = $day->format('Y-m-d'); $schedule = $empSchedules->get($dayKey); @endphp
                    <td class="text-center py-2 px-1 {{ $day->isToday() ? 'bg-hotel-50' : '' }}">
                        @if($schedule)
                        @php $hours = $schedule->duration_hours; $totalHours += $hours; @endphp
                        <div class="mx-auto max-w-20 p-1.5 rounded-lg bg-green-100 text-green-800 text-xs cursor-pointer hover:bg-green-200 transition-colors">
                            <p class="font-semibold">{{ $schedule->start_time->format('H:i') }}</p>
                            <p class="text-green-600">{{ $schedule->end_time->format('H:i') }}</p>
                            <p class="text-green-500">{{ $hours }}h</p>
                        </div>
                        @else
                        <button onclick="openScheduleModal({{ $emp->id }}, '{{ $dayKey }}')"
                                class="w-8 h-8 rounded-full border-2 border-dashed border-gray-200 flex items-center justify-center text-gray-300 hover:border-hotel-400 hover:text-hotel-400 transition-colors mx-auto">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        </button>
                        @endif
                    </td>
                    @endfor
                    <td class="text-center font-bold text-hotel-700">{{ $totalHours }}h</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Schedule modal --}}
    <div id="schedule-modal" class="modal-overlay hidden" x-data="{empId: '', date: '', start: '08:00', end: '17:00', shift: 'morning'}">
        <div class="modal-box max-w-sm">
            <h2 class="modal-title mb-4">Ajouter un horaire</h2>
            <form action="{{ route('staff.schedules.store') }}" method="POST">
                @csrf
                <input type="hidden" name="employee_id" x-bind:value="empId">
                <input type="hidden" name="work_date" x-bind:value="date">
                <div class="space-y-3">
                    <div>
                        <label class="form-label">Shift</label>
                        <select name="shift" x-model="shift" class="form-select">
                            @foreach(['morning'=>'Matin (8h-16h)','afternoon'=>'Après-midi (14h-22h)','night'=>'Nuit (22h-6h)','split'=>'Coupé'] as $v=>$l)
                            <option value="{{ $v }}">{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="form-label">Début</label>
                            <input type="time" name="start_time" x-model="start" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Fin</label>
                            <input type="time" name="end_time" x-model="end" class="form-input">
                        </div>
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-4">
                    <button type="button" onclick="document.getElementById('schedule-modal').classList.add('hidden')" class="btn-secondary">Annuler</button>
                    <button type="submit" class="btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
    function openScheduleModal(empId, date) {
        const modal = document.getElementById('schedule-modal');
        modal._x_dataStack[0].empId = empId;
        modal._x_dataStack[0].date = date;
        modal.classList.remove('hidden');
    }
    </script>
    @endpush
</x-app-layout>
