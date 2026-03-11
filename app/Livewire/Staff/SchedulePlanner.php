<?php

namespace App\Livewire\Staff;

use App\Models\Employee;
use App\Models\Schedule;
use Carbon\Carbon;
use Livewire\Component;

class SchedulePlanner extends Component
{
    public string $weekDate = '';
    public bool $showModal = false;
    public ?int $selectedEmployeeId = null;
    public string $selectedDate = '';
    public string $startTime = '08:00';
    public string $endTime = '17:00';
    public string $shift = 'morning';

    public function mount(): void
    {
        $this->weekDate = now()->startOfWeek()->format('Y-m-d');
    }

    public function previousWeek(): void
    {
        $this->weekDate = Carbon::parse($this->weekDate)->subWeek()->format('Y-m-d');
    }

    public function nextWeek(): void
    {
        $this->weekDate = Carbon::parse($this->weekDate)->addWeek()->format('Y-m-d');
    }

    public function openModal(int $employeeId, string $date): void
    {
        $this->selectedEmployeeId = $employeeId;
        $this->selectedDate       = $date;
        $this->showModal          = true;
    }

    public function saveSchedule(): void
    {
        $this->validate([
            'selectedEmployeeId' => 'required|exists:employees,id',
            'selectedDate'       => 'required|date',
            'startTime'          => 'required',
            'endTime'            => 'required',
        ]);

        Schedule::updateOrCreate(
            ['employee_id' => $this->selectedEmployeeId, 'work_date' => $this->selectedDate],
            ['start_time' => $this->startTime, 'end_time' => $this->endTime, 'shift' => $this->shift]
        );

        $this->showModal = false;
        $this->dispatch('success', 'Horaire enregistré');
    }

    public function deleteSchedule(int $scheduleId): void
    {
        Schedule::findOrFail($scheduleId)->delete();
        $this->dispatch('success', 'Horaire supprimé');
    }

    public function render()
    {
        $weekStart = Carbon::parse($this->weekDate)->startOfWeek();
        $weekEnd   = $weekStart->clone()->endOfWeek();

        $employees = Employee::where('status', 'active')->with('department')->orderBy('last_name')->get();

        $schedules = Schedule::with('employee')
            ->whereBetween('work_date', [$weekStart, $weekEnd])
            ->get()
            ->groupBy('employee_id');

        return view('livewire.staff.schedule-planner', compact('weekStart', 'weekEnd', 'employees', 'schedules'));
    }
}
