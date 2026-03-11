<?php
namespace App\Services;
use App\Models\{Invoice, InvoiceItem, Reservation, Payment};
use Illuminate\Support\Facades\DB;

class InvoiceService
{
    public function createFromReservation(Reservation $reservation): Invoice
    {
        return DB::transaction(function() use ($reservation) {
            $reservation->load(['room.type','orders'=>fn($q)=>$q->where('is_invoiced',false)]);
            $items = [];

            // Room charges
            $items[] = [
                'description' => "Séjour - Chambre {$reservation->room->number} ({$reservation->room->type->name}) - {$reservation->nights_count} nuit(s)",
                'type'        => 'room',
                'quantity'    => $reservation->nights_count,
                'unit_price'  => $reservation->room_price_per_night,
                'total_price' => $reservation->subtotal,
            ];

            // Restaurant orders
            $ordersTotal = 0;
            foreach ($reservation->orders as $order) {
                $ordersTotal += $order->total_amount;
                $items[] = [
                    'description' => "Restaurant - Commande #{$order->order_number}",
                    'type'        => 'restaurant',
                    'quantity'    => 1,
                    'unit_price'  => $order->total_amount,
                    'total_price' => $order->total_amount,
                ];
                $order->update(['is_invoiced'=>true]);
            }

            $subtotal = collect($items)->sum('total_price');
            $taxRate  = (float)\App\Models\HotelSetting::get('default_tax_rate', 18);
            $taxAmt   = $subtotal * ($taxRate / 100);
            $discount = $reservation->discount_amount ?? 0;
            $total    = $subtotal + $taxAmt - $discount;

            $invoice = Invoice::create([
                'reservation_id'  => $reservation->id,
                'client_id'       => $reservation->client_id,
                'user_id'         => auth()->id() ?? 1,
                'type'            => $ordersTotal > 0 ? 'mixed' : 'room',
                'status'          => 'issued',
                'issue_date'      => today(),
                'subtotal'        => $subtotal,
                'tax_rate'        => $taxRate,
                'tax_amount'      => $taxAmt,
                'discount_amount' => $discount,
                'total_amount'    => $total,
                'paid_amount'     => $reservation->deposit_amount,
                'balance_due'     => max(0, $total - $reservation->deposit_amount),
            ]);

            foreach ($items as $item) {
                $invoice->items()->create($item);
            }

            if ($reservation->deposit_amount > 0) {
                Payment::create([
                    'invoice_id' => $invoice->id,
                    'user_id'    => auth()->id() ?? 1,
                    'amount'     => $reservation->deposit_amount,
                    'method'     => 'cash',
                    'paid_at'    => $reservation->created_at,
                    'notes'      => 'Acompte à la réservation',
                ]);
            }

            $invoice->recalculate();
            $reservation->client->updateTotalSpent();
            return $invoice;
        });
    }

    public function addPayment(Invoice $invoice, array $data): Payment
    {
        return DB::transaction(function() use ($invoice, $data) {
            $payment = Payment::create([
                'invoice_id' => $invoice->id,
                'user_id'    => auth()->id(),
                'amount'     => $data['amount'],
                'method'     => $data['method'],
                'reference'  => $data['reference'] ?? null,
                'paid_at'    => now(),
                'notes'      => $data['notes'] ?? null,
            ]);
            $invoice->recalculate();
            $invoice->client->updateTotalSpent();
            return $payment;
        });
    }
}
