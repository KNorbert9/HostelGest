<?php
namespace App\Services;
use App\Models\{Reservation, Room, Invoice};
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReservationService
{
    public function __construct(private InvoiceService $invoiceService) {}

    public function create(array $data): Reservation
    {
        return DB::transaction(function() use ($data) {
            $room     = Room::findOrFail($data['room_id']);
            $checkIn  = Carbon::parse($data['check_in_date']);
            $checkOut = Carbon::parse($data['check_out_date']);
            $nights   = $checkIn->diffInDays($checkOut);
            $price    = $room->type->getPriceForDates($checkIn, $checkOut);
            $sub      = $price * $nights;
            $taxRate  = (float) \App\Models\HotelSetting::get('default_tax_rate', 18);
            $tax      = $sub * ($taxRate / 100);
            $discount = $data['discount_amount'] ?? 0;
            $total    = $sub + $tax - $discount;
            $deposit  = $total * ((float) \App\Models\HotelSetting::get('deposit_percentage', 30) / 100);

            $reservation = Reservation::create(array_merge($data, [
                'room_price_per_night' => $price,
                'total_nights'         => $nights,
                'subtotal'             => $sub,
                'tax_amount'           => $tax,
                'discount_amount'      => $discount,
                'total_amount'         => $total,
                'deposit_amount'       => $deposit,
                'status'               => 'confirmed',
                'user_id'              => auth()->id(),
            ]));

            if ($checkIn->isToday()) {
                $room->update(['status' => 'reserved']);
            }

            return $reservation;
        });
    }

    public function checkIn(Reservation $reservation): void
    {
        DB::transaction(function() use ($reservation) {
            $reservation->update(['status'=>'checked_in','actual_check_in'=>now()]);
            $reservation->room->update(['status'=>'occupied']);
        });
    }

    public function checkOut(Reservation $reservation): Invoice
    {
        return DB::transaction(function() use ($reservation) {
            $reservation->update(['status'=>'checked_out','actual_check_out'=>now()]);
            $reservation->room->update(['status'=>'cleaning']);
            return $this->invoiceService->createFromReservation($reservation);
        });
    }

    public function cancel(Reservation $reservation, string $reason = ''): void
    {
        DB::transaction(function() use ($reservation) {
            $reservation->update(['status'=>'cancelled','notes'=>$reservation->notes."\nAnnulée le ".now()->format('d/m/Y H:i')]);
            if (in_array($reservation->room->status, ['reserved','occupied'])) {
                $reservation->room->update(['status'=>'available']);
            }
        });
    }
}
