<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\{Reservation, Room, Client, User, Invoice, InvoiceItem, Payment};
use Carbon\Carbon;

class ReservationSeeder extends Seeder
{
    public function run(): void
    {
        $clients = Client::all();
        $rooms   = Room::with('type')->get();
        $admin   = User::first();

        if ($clients->isEmpty() || $rooms->isEmpty()) return;

        $reservations = [
            [
                'client' => 0, 'room' => 0,
                'check_in' => Carbon::today()->subDays(2),
                'check_out' => Carbon::today()->addDays(3),
                'status' => 'checked_in',
                'adults' => 2,
            ],
            [
                'client' => 1, 'room' => 1,
                'check_in' => Carbon::today()->addDays(1),
                'check_out' => Carbon::today()->addDays(5),
                'status' => 'confirmed',
                'adults' => 2,
            ],
            [
                'client' => 2, 'room' => 2,
                'check_in' => Carbon::today()->addDays(3),
                'check_out' => Carbon::today()->addDays(7),
                'status' => 'confirmed',
                'adults' => 1,
            ],
            [
                'client' => 3, 'room' => 3,
                'check_in' => Carbon::today()->subDays(10),
                'check_out' => Carbon::today()->subDays(5),
                'status' => 'checked_out',
                'adults' => 2,
            ],
        ];

        foreach ($reservations as $idx => $data) {
            $client = $clients->get($idx % $clients->count());
            $room   = $rooms->get($data['room'] % $rooms->count());
            if (!$client || !$room) continue;

            $nights = $data['check_in']->diffInDays($data['check_out']);
            $price  = (float) $room->type->base_price;
            $sub    = $price * $nights;
            $tax    = $sub * 0.18;
            $total  = $sub + $tax;

            $res = Reservation::firstOrCreate(
                ['client_id'=>$client->id,'room_id'=>$room->id,'check_in_date'=>$data['check_in']->toDateString()],
                [
                    'user_id'             => $admin->id,
                    'check_out_date'      => $data['check_out']->toDateString(),
                    'adults'              => $data['adults'],
                    'children'            => 0,
                    'total_nights'        => $nights,
                    'room_price_per_night'=> $price,
                    'subtotal'            => $sub,
                    'tax_amount'          => $tax,
                    'discount_amount'     => 0,
                    'total_amount'        => $total,
                    'deposit_amount'      => $total * 0.3,
                    'status'              => $data['status'],
                    'source'              => 'direct',
                ]
            );

            // Create invoice for checked_out reservations
            if ($data['status'] === 'checked_out' && $res->invoices()->doesntExist()) {
                $invoice = Invoice::create([
                    'reservation_id' => $res->id,
                    'client_id'      => $client->id,
                    'user_id'        => $admin->id,
                    'type'           => 'room',
                    'status'         => 'paid',
                    'issue_date'     => $data['check_out'],
                    'subtotal'       => $sub,
                    'tax_rate'       => 18,
                    'tax_amount'     => $tax,
                    'discount_amount'=> 0,
                    'total_amount'   => $total,
                    'paid_amount'    => $total,
                    'balance_due'    => 0,
                ]);
                $invoice->items()->create(['description'=>"Séjour {$room->number} ({$nights} nuit(s))",'type'=>'room','quantity'=>$nights,'unit_price'=>$price,'total_price'=>$sub]);
                Payment::create(['invoice_id'=>$invoice->id,'user_id'=>$admin->id,'amount'=>$total,'method'=>'cash','paid_at'=>$data['check_out']]);
            }
        }
    }
}
