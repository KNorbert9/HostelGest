<?php
namespace App\Livewire\Reservations;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Reservation;
use App\Services\ReservationService;

class ReservationIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $statusFilter = '';
    public string $dateFilter = 'all';
    public string $sortField = 'created_at';
    public string $sortDir = 'desc';
    public ?int $confirmCancel = null;

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingStatusFilter(): void { $this->resetPage(); }

    public function sort(string $field): void {
        if ($this->sortField === $field) {
            $this->sortDir = $this->sortDir === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDir = 'asc';
        }
    }

    public function checkIn(int $id, ReservationService $service): void
    {
        $res = Reservation::find($id);
        if ($res && $res->status === 'confirmed') {
            $service->checkIn($res);
            $this->dispatch('success', 'Check-in effectué pour '.$res->client->full_name);
        }
    }

    public function cancel(int $id, ReservationService $service): void
    {
        $res = Reservation::find($id);
        if ($res) {
            $service->cancel($res);
            $this->confirmCancel = null;
            $this->dispatch('success', 'Réservation annulée.');
        }
    }

    public function render()
    {
        $reservations = Reservation::with(['client','room.type','user'])
            ->when($this->search, fn($q) => $q->where(function($q2) {
                $q2->whereHas('client', fn($c) => $c->where('first_name','like',"%{$this->search}%")->orWhere('last_name','like',"%{$this->search}%"))
                   ->orWhere('reservation_number','like',"%{$this->search}%");
            }))
            ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
            ->when($this->dateFilter === 'today',     fn($q) => $q->whereDate('check_in_date', today()))
            ->when($this->dateFilter === 'checkin',   fn($q) => $q->where('status','checked_in'))
            ->when($this->dateFilter === 'checkout',  fn($q) => $q->whereDate('check_out_date',today())->where('status','checked_in'))
            ->orderBy($this->sortField, $this->sortDir)
            ->paginate(15);

        return view('livewire.reservations.reservation-index', ['reservations' => $reservations]);
    }
}
