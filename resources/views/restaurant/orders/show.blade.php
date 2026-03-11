<x-app-layout>
    <x-slot name="title">Commande {{ $order->order_number }}</x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">{{ $order->order_number }}</h1>
            <p class="page-subtitle">{{ $order->created_at->format('d/m/Y H:i') }}</p>
        </div>
        <div class="flex gap-3">
            @if(!in_array($order->status, ['served','cancelled']))
            <form action="{{ route('restaurant.orders.status', $order) }}" method="POST" class="flex gap-2">
                @csrf @method('PATCH')
                <select name="status" class="form-select py-2">
                    @foreach(['pending'=>'En attente','preparing'=>'En préparation','ready'=>'Prêt','served'=>'Servi'] as $v=>$l)
                    <option value="{{ $v }}" {{ $order->status === $v ? 'selected' : '' }}>{{ $l }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-primary">Mettre à jour</button>
            </form>
            @endif
            <a href="{{ route('restaurant.orders.index') }}" class="btn-secondary">Retour</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
            <div class="card">
                <h3 class="card-title mb-4">Articles commandés</h3>
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead><tr><th>Article</th><th class="text-center">Qté</th><th class="text-right">Prix unit.</th><th class="text-right">Total</th></tr></thead>
                        <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td>
                                <p class="font-medium">{{ $item->menuItem->name }}</p>
                                @if($item->notes) <p class="text-xs text-gray-500">{{ $item->notes }}</p> @endif
                            </td>
                            <td class="text-center">{{ $item->quantity }}</td>
                            <td class="text-right text-sm">{{ number_format($item->unit_price, 0, ',', ' ') }} FCFA</td>
                            <td class="text-right font-semibold">{{ number_format($item->total_price, 0, ',', ' ') }} FCFA</td>
                        </tr>
                        @endforeach
                        </tbody>
                        <tfoot>
                            <tr><td colspan="3" class="text-right text-gray-500 py-2">Sous-total HT</td><td class="text-right">{{ number_format($order->subtotal, 0, ',', ' ') }} FCFA</td></tr>
                            <tr><td colspan="3" class="text-right text-gray-500">TVA (18%)</td><td class="text-right">{{ number_format($order->tax_amount, 0, ',', ' ') }} FCFA</td></tr>
                            <tr class="font-bold text-lg"><td colspan="3" class="text-right pt-2">TOTAL TTC</td><td class="text-right text-hotel-700 pt-2">{{ number_format($order->total_amount, 0, ',', ' ') }} FCFA</td></tr>
                        </tfoot>
                    </table>
                </div>
                @if($order->notes)
                <div class="mt-3 p-3 bg-yellow-50 rounded-xl">
                    <p class="text-xs text-yellow-800 font-medium">Note cuisine:</p>
                    <p class="text-sm text-yellow-900">{{ $order->notes }}</p>
                </div>
                @endif
            </div>
        </div>
        <div class="space-y-4">
            <div class="card">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Informations</h3>
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Type</dt>
                        <dd class="font-medium">{{ ['dine_in'=>'Sur place','room_service'=>'Room service','takeaway'=>'Emporter'][$order->type] ?? $order->type }}</dd>
                    </div>
                    @if($order->restaurantTable)
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Table</dt>
                        <dd class="font-medium">{{ $order->restaurantTable->number }}</dd>
                    </div>
                    @endif
                    @if($order->reservation)
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Chambre</dt>
                        <dd class="font-medium">{{ $order->reservation->room->number }}</dd>
                    </div>
                    @endif
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Statut</dt>
                        <dd>
                            <span class="badge
                                @if($order->status==='served') badge-green
                                @elseif($order->status==='ready') badge-blue
                                @elseif($order->status==='preparing') badge-yellow
                                @elseif($order->status==='cancelled') badge-red
                                @else badge-gray @endif">
                                {{ ['pending'=>'En attente','preparing'=>'En préparation','ready'=>'Prêt','served'=>'Servi','cancelled'=>'Annulé'][$order->status] }}
                            </span>
                        </dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Facturé</dt>
                        <dd>{{ $order->is_invoiced ? '✓ Oui' : '✗ Non' }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</x-app-layout>
