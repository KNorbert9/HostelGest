<?php
namespace App\Livewire\Rooms;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\{Room, RoomType};

class RoomIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $statusFilter = '';
    public string $typeFilter = '';
    public string $viewMode = 'grid'; // grid or table
    public ?int $selectedRoom = null;

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingStatusFilter(): void { $this->resetPage(); }
    public function updatingTypeFilter(): void { $this->resetPage(); }

    public function updateStatus(int $roomId, string $status): void
    {
        $room = Room::find($roomId);
        if ($room) {
            $room->update(['status' => $status]);
            $this->dispatch('success', 'Statut mis à jour: '.$room->number.' → '.$room->status_label);
        }
    }

    public function render()
    {
        $rooms = Room::query()
            ->with('type', 'currentReservation.client')
            ->where('is_active', true)
            ->when($this->search, fn($q) => $q->where('number', 'like', "%{$this->search}%"))
            ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
            ->when($this->typeFilter, fn($q) => $q->where('room_type_id', $this->typeFilter))
            ->orderBy('number')
            ->paginate($this->viewMode === 'grid' ? 24 : 15);

        return view('livewire.rooms.room-index', [
            'rooms'     => $rooms,
            'types'     => RoomType::where('is_active', true)->get(),
            'stats'     => [
                'available'   => Room::where('status','available')->where('is_active',true)->count(),
                'occupied'    => Room::where('status','occupied')->where('is_active',true)->count(),
                'cleaning'    => Room::where('status','cleaning')->where('is_active',true)->count(),
                'maintenance' => Room::where('status','maintenance')->where('is_active',true)->count(),
            ],
        ]);
    }
}
