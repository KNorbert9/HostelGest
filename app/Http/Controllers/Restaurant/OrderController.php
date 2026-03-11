<?php
namespace App\Http\Controllers\Restaurant;
use App\Http\Controllers\Controller;
use App\Models\{Order, RestaurantTable, Client, Reservation};
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index() {
        $tables = RestaurantTable::where('is_active',true)->orderBy('zone')->orderBy('number')->get();
        $activeOrders = Order::with(['items.menuItem','restaurantTable','reservation.room'])->whereNotIn('status',['served','cancelled'])->latest()->get();
        $orders = Order::with(['items','restaurantTable'])->when(request('status'), fn($q) => $q->where('status',request('status')))->latest()->paginate(20);
        return view('restaurant.orders.index', compact('tables','activeOrders','orders'));
    }
    public function create() {
        $tables = RestaurantTable::where('is_active',true)->orderBy('zone')->orderBy('number')->get();
        $activeReservations = Reservation::where('status','checked_in')->with('client','room')->get();
        $categories = \App\Models\MenuCategory::with(['items' => fn($q) => $q->where('is_available',true)])->where('is_active',true)->orderBy('sort_order')->get();
        return view('restaurant.orders.create', compact('tables','activeReservations','categories'));
    }
    public function show(Order $order) { return view('restaurant.orders.show',['order'=>$order->load(['restaurantTable','items.menuItem','reservation.room','client','user'])]); }
    public function store(Request $request) {
        $data = $request->validate([
            'restaurant_table_id' => 'nullable|exists:restaurant_tables,id',
            'reservation_id'      => 'nullable|exists:reservations,id',
            'client_id'           => 'nullable|exists:clients,id',
            'type'                => 'required|in:dine_in,room_service,takeaway',
            'notes'               => 'nullable|string',
            'items'               => 'required|json',
        ]);

        $cartItems = json_decode($data['items'], true);

        if (empty($cartItems)) {
            return back()->withErrors(['items' => 'Le panier est vide.'])->withInput();
        }

        $order = Order::create([
            'restaurant_table_id' => $data['restaurant_table_id'] ?? null,
            'reservation_id'      => $data['reservation_id'] ?? null,
            'client_id'           => $data['client_id'] ?? null,
            'user_id'             => auth()->id(),
            'type'                => $data['type'],
            'notes'               => $data['notes'] ?? null,
            'status'              => 'pending',
            'subtotal'            => 0,
            'tax_amount'          => 0,
            'total_amount'        => 0,
        ]);

        foreach ($cartItems as $cartItem) {
            $menuItem = \App\Models\MenuItem::find($cartItem['id']);
            if (!$menuItem) continue;

            $qty        = (int) ($cartItem['quantity'] ?? 1);
            $unitPrice  = (float) $menuItem->price;
            $totalPrice = $unitPrice * $qty;

            $order->items()->create([
                'menu_item_id' => $menuItem->id,
                'quantity'     => $qty,
                'unit_price'   => $unitPrice,
                'total_price'  => $totalPrice,
            ]);
        }

        $order->calculateTotals();

        if (!empty($data['restaurant_table_id'])) {
            RestaurantTable::find($data['restaurant_table_id'])->update(['status' => 'occupied']);
        }

        return redirect()->route('restaurant.orders.show', $order)->with('success', 'Commande créée avec succès.');
    }
    public function edit(Order $order)   { return view('restaurant.orders.edit',['order'=>$order]); }
    public function update(Request $r, Order $order) { $order->update($r->only(['notes','status'])); return redirect()->back()->with('success','Commande mise à jour.'); }
    public function destroy(Order $order) { $order->update(['status'=>'cancelled']); return redirect()->route('restaurant.orders.index')->with('success','Commande annulée.'); }
    public function updateStatus(Request $r, Order $order) {
        $r->validate(['status'=>'required|in:pending,preparing,ready,served,cancelled']);
        $order->update(['status'=>$r->status]);
        if ($r->status === 'served' && $order->restaurantTable) { $order->restaurantTable->update(['status'=>'available']); }
        return response()->json(['success'=>true]);
    }
}
