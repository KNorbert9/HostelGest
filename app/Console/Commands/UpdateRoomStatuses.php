<?php

namespace App\Console\Commands;

use App\Models\Reservation;
use App\Models\Room;
use Illuminate\Console\Command;

class UpdateRoomStatuses extends Command
{
    protected $signature   = 'hotel:update-rooms';
    protected $description = 'Update room statuses based on reservations (check-outs)';

    public function handle(): int
    {
        // Auto check-out rooms where check_out_date has passed
        $overdueReservations = Reservation::where('status', 'checked_in')
            ->whereDate('check_out_date', '<', today())
            ->with('room')
            ->get();

        foreach ($overdueReservations as $reservation) {
            $reservation->update([
                'status'          => 'checked_out',
                'actual_check_out' => now(),
            ]);
            $reservation->room->update(['status' => 'cleaning']);
            $this->line("Auto check-out: {$reservation->reservation_number} → Chambre {$reservation->room->number}");
        }

        // Mark expired reservations as no_show
        $noShows = Reservation::where('status', 'confirmed')
            ->whereDate('check_in_date', '<', today())
            ->get();

        foreach ($noShows as $reservation) {
            $reservation->update(['status' => 'no_show']);
            $reservation->room->update(['status' => 'available']);
            $this->line("No-show: {$reservation->reservation_number}");
        }

        $this->info("Statuts mis à jour: {$overdueReservations->count()} check-out(s), {$noShows->count()} no-show(s)");

        return self::SUCCESS;
    }
}
