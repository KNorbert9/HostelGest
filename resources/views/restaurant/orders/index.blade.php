<x-app-layout>
    <x-slot name="title">Commandes restaurant</x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">Commandes</h1>
            <p class="page-subtitle">Restaurant & Bar</p>
        </div>
        <a href="{{ route('restaurant.orders.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Nouvelle commande
        </a>
    </div>

    {{-- Tables en temps réel --}}
    <div class="card mb-6">
        <h3 class="card-title mb-3">Tables</h3>
        <div class="grid grid-cols-3 sm:grid-cols-5 lg:grid-cols-7 gap-2">
            @foreach($tables as $table)
            <div class="text-center p-3 rounded-xl border-2 cursor-pointer transition-all
                {{ $table->status === 'available' ? 'border-green-200 bg-green-50 hover:bg-green-100' :
                   ($table->status === 'occupied' ? 'border-red-200 bg-red-50' : 'border-yellow-200 bg-yellow-50') }}">
                <p class="font-bold text-lg {{ $table->status === 'available' ? 'text-green-700' : ($table->status === 'occupied' ? 'text-red-700' : 'text-yellow-700') }}">
                    {{ $table->number }}
                </p>
                <p class="text-xs text-gray-500">{{ $table->capacity }}p</p>
                <span class="text-xs {{ $table->status === 'available' ? 'text-green-600' : ($table->status === 'occupied' ? 'text-red-600' : 'text-yellow-600') }}">
                    {{ $table->status_label }}
                </span>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Active orders --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 mb-6">
        @forelse($activeOrders as $order)
        <div class="card border-l-4 {{ $order->status === 'pending' ? 'border-l-yellow-400' : ($order->status === 'preparing' ? 'border-l-blue-400' : 'border-l-green-400') }}">
            <div class="flex justify-between items-start mb-2">
                <div>
                    <p class="font-bold text-hotel-700">{{ $order->order_number }}</p>
                    <p class="text-xs text-gray-500">
                        @if($order->restaurantTable) Table {{ $order->restaurantTable->number }}
                        @elseif($order->type === 'room_service') Room service Ch.{{ $order->reservation?->room?->number }}
                        @else Emporter
                        @endif
                    </p>
                </div>
                <select wire:ignore onchange="updateOrderStatus({{ $order->id }}, this.value)"
                        class="text-xs border border-gray-200 rounded-lg px-2 py-1 cursor-pointer
                        {{ $order->status === 'pending' ? 'text-yellow-700 bg-yellow-50' :
                           ($order->status === 'preparing' ? 'text-blue-700 bg-blue-50' :
                            ($order->status === 'ready' ? 'text-green-700 bg-green-50' : 'text-gray-600')) }}">
                    @foreach(['pending'=>'En attente','preparing'=>'En préparation','ready'=>'Prêt','served'=>'Servi'] as $v=>$l)
                    <option value="{{ $v }}" {{ $order->status === $v ? 'selected' : '' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <div class="space-y-1 mb-3">
                @foreach($order->items->take(3) as $item)
                <p class="text-xs text-gray-600">{{ $item->quantity }}x {{ $item->menuItem->name }}</p>
                @endforeach
                @if($order->items->count() > 3)
                <p class="text-xs text-gray-400">+{{ $order->items->count() - 3 }} autres</p>
                @endif
            </div>
            <div class="flex justify-between items-center">
                <p class="font-bold text-hotel-700">{{ number_format($order->total_amount, 0, ',', ' ') }} FCFA</p>
                <a href="{{ route('restaurant.orders.show', $order) }}" class="btn-secondary btn-sm">Détails</a>
            </div>
        </div>
        @empty
        <div class="col-span-full empty-state py-8">
            <p class="empty-title">Aucune commande active</p>
        </div>
        @endforelse
    </div>

    {{-- All orders table --}}
    <div class="card">
        <div class="card-header mb-3">
            <h3 class="card-title">Historique</h3>
            <form method="GET" class="flex gap-2">
                <select name="status" class="form-select py-1.5 text-sm w-auto" onchange="this.form.submit()">
                    <option value="">Tous</option>
                    @foreach(['pending'=>'Attente','preparing'=>'Préparation','ready'=>'Prêt','served'=>'Servi','cancelled'=>'Annulé'] as $v=>$l)
                    <option value="{{ $v }}" {{ request('status') === $v ? 'selected' : '' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </form>
        </div>
        <div class="table-wrapper">
            <table class="data-table">
                <thead><tr>
                    <th>N° Commande</th><th>Table/Type</th><th>Articles</th><th>Total</th><th>Statut</th><th>Heure</th><th>Actions</th>
                </tr></thead>
                <tbody>
                @forelse($orders as $order)
                <tr>
                    <td class="font-mono text-sm font-semibold">{{ $order->order_number }}</td>
                    <td class="text-sm">
                        @if($order->restaurantTable) T.{{ $order->restaurantTable->number }}
                        @elseif($order->type === 'room_service') Room Service
                        @else À emporter @endif
                    </td>
                    <td class="text-sm text-gray-500">{{ $order->items->count() }} article(s)</td>
                    <td class="font-semibold text-sm">{{ number_format($order->total_amount, 0, ',', ' ') }} FCFA</td>
                    <td>
                        <span class="badge
                            @if($order->status==='served') badge-green
                            @elseif($order->status==='ready') badge-blue
                            @elseif($order->status==='preparing') badge-yellow
                            @elseif($order->status==='cancelled') badge-red
                            @else badge-gray @endif">
                            {{ ['pending'=>'Attente','preparing'=>'Préparation','ready'=>'Prêt','served'=>'Servi','cancelled'=>'Annulé'][$order->status] ?? $order->status }}
                        </span>
                    </td>
                    <td class="text-xs text-gray-500">{{ $order->created_at->format('H:i') }}</td>
                    <td>
                        <a href="{{ route('restaurant.orders.show', $order) }}" class="btn-icon text-gray-500 hover:bg-gray-100">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-8 text-gray-400">Aucune commande</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">{{ $orders->links() }}</div>

    @push('scripts')
    <script>
    function updateOrderStatus(id, status) {
        fetch(`/restaurant/orders/${id}/status`, {
            method: 'PATCH',
            headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content},
            body: JSON.stringify({status})
        }).then(r => r.json()).then(d => { if(d.success) window.location.reload(); });
    }
    </script>
    @endpush
</x-app-layout>
