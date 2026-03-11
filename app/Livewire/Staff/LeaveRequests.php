<?php

namespace App\Livewire\Staff;

use App\Models\LeaveRequest;
use Livewire\Component;
use Livewire\WithPagination;

class LeaveRequests extends Component
{
    use WithPagination;

    public string $statusFilter = '';

    public function approve(int $id): void
    {
        $leave = LeaveRequest::findOrFail($id);
        $leave->update(['status' => 'approved', 'approved_by' => auth()->id()]);
        $this->dispatch('success', 'Congé approuvé');
    }

    public function reject(int $id): void
    {
        $leave = LeaveRequest::findOrFail($id);
        $leave->update(['status' => 'rejected', 'approved_by' => auth()->id()]);
        $this->dispatch('error', 'Congé refusé');
    }

    public function render()
    {
        $pendingLeaves = LeaveRequest::with('employee')
            ->where('status', 'pending')
            ->latest()
            ->get();

        $leaves = LeaveRequest::with('employee')
            ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
            ->latest()
            ->paginate(20);

        return view('livewire.staff.leave-requests', compact('pendingLeaves', 'leaves'));
    }
}
