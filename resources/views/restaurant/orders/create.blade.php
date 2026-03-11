<x-app-layout>
    <x-slot name="title">Nouvelle commande</x-slot>

    <div class="page-header">
        <div><h1 class="page-title">Nouvelle commande</h1></div>
        <a href="{{ route('restaurant.orders.index') }}" class="btn-secondary">Retour</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6" x-data="orderForm()">
        {{-- Menu --}}
        <div class="lg:col-span-3">
            <div class="card mb-4">
                <h3 class="card-title mb-3">Type de commande</h3>
                <div class="flex gap-3">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" x-model="orderType" value="dine_in" class="form-radio">
                        <span class="text-sm font-medium">Sur place</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" x-model="orderType" value="room_service" class="form-radio">
                        <span class="text-sm font-medium">Room service</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" x-model="orderType" value="takeaway" class="form-radio">
                        <span class="text-sm font-medium">Emporter</span>
                    </label>
                </div>
                <div class="mt-3" x-show="orderType === 'dine_in'">
                    <label class="form-label">Table</label>
                    <select x-model="tableId" class="form-select">
                        <option value="">Sélectionner une table</option>
                        @foreach($tables as $table)
                        <option value="{{ $table->id }}" {{ $table->status !== 'available' ? 'disabled' : '' }}>
                            Table {{ $table->number }} ({{ $table->capacity }}p) — {{ $table->zone_label }}
                            {{ $table->status !== 'available' ? '— Occupée' : '' }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="mt-3" x-show="orderType === 'room_service'">
                    <label class="form-label">Chambre / Réservation</label>
                    <select x-model="reservationId" class="form-select">
                        <option value="">Sélectionner</option>
                        @foreach($activeReservations as $res)
                        <option value="{{ $res->id }}">Ch. {{ $res->room->number }} — {{ $res->client->full_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Menu items --}}
            @foreach($categories as $category)
            <div class="card mb-3">
                <h3 class="font-semibold text-gray-700 mb-3">{{ $category->name }}</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    @foreach($category->items->where('is_available', true) as $item)
                    <button type="button" @click="addItem({{ $item->id }}, '{{ addslashes($item->name) }}', {{ $item->price }})"
                            class="flex items-center justify-between p-3 border border-gray-200 rounded-xl hover:border-hotel-400 hover:bg-hotel-50 transition-all text-left">
                        <div>
                            <p class="text-sm font-medium text-gray-800">{{ $item->name }}</p>
                            <p class="text-xs text-gray-500">{{ number_format($item->price, 0, ',', ' ') }} FCFA</p>
                        </div>
                        <div class="w-7 h-7 bg-hotel-600 rounded-lg flex items-center justify-center text-white text-lg">+</div>
                    </button>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>

        {{-- Order summary --}}
        <div class="lg:col-span-2">
            <div class="card sticky top-24">
                <h3 class="card-title mb-4">Récapitulatif</h3>
                <div class="space-y-2 min-h-24 mb-4">
                    <template x-for="(item, index) in cartItems" :key="index">
                        <div class="flex items-center gap-3 py-2 border-b border-gray-50">
                            <div class="flex-1">
                                <p class="text-sm font-medium" x-text="item.name"></p>
                                <p class="text-xs text-gray-500" x-text="formatPrice(item.price) + ' FCFA'"></p>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="button" @click="decreaseQty(index)" class="w-6 h-6 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center text-sm hover:bg-gray-200">−</button>
                                <span class="w-6 text-center text-sm font-semibold" x-text="item.quantity"></span>
                                <button type="button" @click="increaseQty(index)" class="w-6 h-6 rounded-full bg-hotel-100 text-hotel-700 flex items-center justify-center text-sm hover:bg-hotel-200">+</button>
                            </div>
                            <p class="text-sm font-bold w-20 text-right" x-text="formatPrice(item.price * item.quantity) + ' F'"></p>
                        </div>
                    </template>
                    <p x-show="cartItems.length === 0" class="text-center text-gray-400 text-sm py-4">Panier vide</p>
                </div>
                <div class="border-t pt-3 space-y-1 text-sm">
                    <div class="flex justify-between text-gray-500">
                        <span>Sous-total HT</span>
                        <span x-text="formatPrice(subtotal) + ' FCFA'"></span>
                    </div>
                    <div class="flex justify-between text-gray-500">
                        <span>TVA (18%)</span>
                        <span x-text="formatPrice(tax) + ' FCFA'"></span>
                    </div>
                    <div class="flex justify-between font-bold text-lg">
                        <span>Total TTC</span>
                        <span class="text-hotel-700" x-text="formatPrice(total) + ' FCFA'"></span>
                    </div>
                </div>
                <div class="mt-4">
                    <label class="form-label">Notes cuisine</label>
                    <textarea x-model="notes" rows="2" class="form-textarea text-sm" placeholder="Allergies, préférences..."></textarea>
                </div>
                <form id="order-form" action="{{ route('restaurant.orders.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="type" :value="orderType">
                    <input type="hidden" name="restaurant_table_id" :value="tableId">
                    <input type="hidden" name="reservation_id" :value="reservationId">
                    <input type="hidden" name="notes" :value="notes">
                    <input type="hidden" name="items" :value="JSON.stringify(cartItems)">
                    <button type="submit" class="btn-primary w-full mt-4 justify-center"
                            :disabled="cartItems.length === 0"
                            :class="cartItems.length === 0 ? 'opacity-50 cursor-not-allowed' : ''">
                        Passer la commande
                    </button>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    function orderForm() {
        return {
            orderType: 'dine_in', tableId: '', reservationId: '', notes: '',
            cartItems: [],
            addItem(id, name, price) {
                const idx = this.cartItems.findIndex(i => i.id === id);
                if (idx >= 0) this.cartItems[idx].quantity++;
                else this.cartItems.push({id, name, price, quantity: 1});
            },
            increaseQty(i) { this.cartItems[i].quantity++; },
            decreaseQty(i) {
                if (this.cartItems[i].quantity <= 1) this.cartItems.splice(i, 1);
                else this.cartItems[i].quantity--;
            },
            get subtotal() { return this.cartItems.reduce((s, i) => s + i.price * i.quantity, 0); },
            get tax() { return Math.round(this.subtotal * 0.18); },
            get total() { return this.subtotal + this.tax; },
            formatPrice(v) { return new Intl.NumberFormat('fr-FR').format(v); }
        }
    }
    </script>
    @endpush
</x-app-layout>
