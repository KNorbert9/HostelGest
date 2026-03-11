<?php

namespace App\Livewire\Staff;

use App\Models\Department;
use App\Models\Employee;
use Livewire\Component;
use Livewire\WithPagination;

class EmployeeIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $departmentFilter = '';
    public string $contractFilter = '';
    public string $statusFilter = 'active';

    public function render()
    {
        $employees = Employee::with('department')
            ->when($this->search, fn($q) => $q->where(fn($q) =>
                $q->where('first_name', 'like', "%{$this->search}%")
                  ->orWhere('last_name', 'like', "%{$this->search}%")
                  ->orWhere('employee_number', 'like', "%{$this->search}%")
                  ->orWhere('position', 'like', "%{$this->search}%")
            ))
            ->when($this->departmentFilter, fn($q) => $q->where('department_id', $this->departmentFilter))
            ->when($this->contractFilter, fn($q) => $q->where('contract_type', $this->contractFilter))
            ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
            ->latest()
            ->paginate(20);

        $departments = Department::withCount(['employees as active_employees_count' => fn($q) => $q->where('status', 'active')])->get();
        $totalCount  = Employee::where('status', 'active')->count();

        return view('livewire.staff.employee-index', compact('employees', 'departments', 'totalCount'));
    }
}
