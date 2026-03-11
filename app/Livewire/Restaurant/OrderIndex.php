<?php

namespace App\Livewire\Restaurant;

use App\Models\Order;
use App\Models\RestaurantTable;
use Livewire\Component;
use Livewire\WithPagination;

class OrderIndex extends Component
{
    use WithPagination;

    public string $statusFilter = '';

    public function updateStatus(int $orderId, string $status): void
    {
        $order = Order::findOrFail($orderId);
        $order->update(['status' => $status]);

        if ($status === 'served' && $order->restaurantTable) {
            // Check if any other active orders on same table
            $hasOtherOrders = Order::where('restaurant_table_id', $order->restaurantTable->id)
                ->whereNotIn('status', ['served','cancelled'])
                ->where('id', '!=', $orderId)
                ->exists();
            if (!$hasOtherOrders) {
                $order->restaurantTable->update(['status' => 'available']);
            }
        }

        $this->dispatch('success', 'Statut de la commande mis à jour');
    }

    public function render()
    {
        $activeOrders = Order::with(['items.menuItem', 'restaurantTable', 'reservation.room'])
            ->whereNotIn('status', ['served','cancelled'])
            ->latest()
            ->get();

        $orders = Order::with(['items', 'restaurantTable'])
            ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
            ->latest()
            ->paginate(20);

        $tables = RestaurantTable::orderBy('number')->get();

        return view('livewire.restaurant.order-index', compact('activeOrders', 'orders', 'tables'));
    }
}
