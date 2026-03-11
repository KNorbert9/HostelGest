<?php
namespace App\Services;
use App\Models\{Room, RoomType, Reservation};
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;

class RoomAvailabilityService
{
    public function getAvailableRooms(Carbon $checkIn, Carbon $checkOut, int $adults = 1, int $children = 0, ?int $typeId = null): Collection
    {
        $occupants  = $adults + $children;
        $blockedIds = Reservation::whereNotIn('status', ['cancelled','no_show'])
            ->where(function($q) use ($checkIn, $checkOut) {
                $q->where(function($q2) use ($checkIn, $checkOut) {
                    $q2->where('check_in_date','<',$checkOut)->where('check_out_date','>',$checkIn);
                });
            })->pluck('room_id');

        return Room::with('type')
            ->where('is_active', true)
            ->where('status', '!=', 'maintenance')
            ->whereNotIn('id', $blockedIds)
            ->whereHas('type', fn($q) => $q->where('capacity','>=',$occupants))
            ->when($typeId, fn($q) => $q->where('room_type_id',$typeId))
            ->get();
    }

    public function getOccupancyStats(\Carbon\Carbon $date): array
    {
        $rooms = Room::where('is_active', true)->get();
        $total = $rooms->count();
        return [
            'total'       => $total,
            'available'   => $rooms->where('status','available')->count(),
            'occupied'    => $rooms->where('status','occupied')->count(),
            'cleaning'    => $rooms->where('status','cleaning')->count(),
            'maintenance' => $rooms->where('status','maintenance')->count(),
            'reserved'    => $rooms->where('status','reserved')->count(),
            'rate'        => $total > 0 ? round(($rooms->where('status','occupied')->count() / $total) * 100, 1) : 0,
        ];
    }
}
