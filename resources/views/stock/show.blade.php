<x-app-layout>
    <x-slot name="title">{{ $item->name }}</x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">{{ $item->name }}</h1>
            <p class="page-subtitle">{{ $item->category->name }} {{ $item->reference ? '· ' . $item->reference : '' }}</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('stock.index') }}" class="btn-secondary">Retour</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="space-y-4">
            <div class="card">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Niveau de stock</h3>
                <div class="text-center mb-4">
                    <p class="text-4xl font-bold {{ $item->isLowStock() ? 'text-red-600' : 'text-green-600' }}">
                        {{ $item->current_stock }}
                    </p>
                    <p class="text-gray-500 text-sm">{{ $item->unit }}</p>
                </div>
                <div class="stock-bar-wrapper mb-2">
                    <div class="stock-bar {{ $item->stock_status === 'out' ? 'bg-red-500' : ($item->stock_status === 'low' ? 'bg-yellow-500' : 'bg-green-500') }}"
                         style="width: {{ min($item->stock_percent, 100) }}%"></div>
                </div>
                <p class="text-xs text-gray-500 text-center">Minimum: {{ $item->minimum_stock }} {{ $item->unit }}</p>
                <div class="mt-4 grid grid-cols-2 gap-2">
                    <button onclick="document.getElementById('in-modal').classList.remove('hidden')" class="btn-success w-full justify-center text-sm">+ Entrée</button>
                    <button onclick="document.getElementById('out-modal').classList.remove('hidden')" class="btn-danger w-full justify-center text-sm">− Sortie</button>
                </div>
            </div>
            <div class="card">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Infos article</h3>
                <dl class="space-y-2 text-sm">
                    <div><dt class="text-xs text-gray-500">Prix unitaire</dt><dd class="font-semibold">{{ number_format($item->unit_price, 0, ',', ' ') }} FCFA</dd></div>
                    <div><dt class="text-xs text-gray-500">Valeur stock</dt><dd class="font-semibold">{{ number_format($item->current_stock * $item->unit_price, 0, ',', ' ') }} FCFA</dd></div>
                    @if($item->supplier)<div><dt class="text-xs text-gray-500">Fournisseur</dt><dd>{{ $item->supplier->name }}</dd></div>@endif
                </dl>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="card">
                <h3 class="card-title mb-4">Historique des mouvements</h3>
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead><tr><th>Date</th><th>Type</th><th>Qté</th><th>Stock après</th><th>Motif</th><th>Par</th></tr></thead>
                        <tbody>
                        @forelse($movements as $mov)
                        <tr>
                            <td class="text-sm">{{ $mov->movement_date->format('d/m/Y H:i') }}</td>
                            <td>
                                <span class="badge {{ $mov->type === 'in' ? 'badge-green' : ($mov->type === 'out' ? 'badge-red' : 'badge-blue') }}">
                                    {{ $mov->type_label }}
                                </span>
                            </td>
                            <td class="font-semibold {{ $mov->type === 'in' ? 'text-green-700' : 'text-red-700' }}">
                                {{ $mov->type === 'in' ? '+' : '-' }}{{ $mov->quantity }}
                            </td>
                            <td class="text-sm font-medium">{{ $mov->stock_after }} {{ $item->unit }}</td>
                            <td class="text-xs text-gray-500">{{ $mov->reason ?? '—' }}</td>
                            <td class="text-xs text-gray-500">{{ $mov->user?->name ?? '—' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center py-8 text-gray-400">Aucun mouvement</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $movements->links() }}</div>
            </div>
        </div>
    </div>

    {{-- Modals --}}
    @foreach(['in'=>['Entrée de stock','btn-success','Enregistrer entrée'], 'out'=>['Sortie de stock','btn-danger','Enregistrer sortie']] as $type=>[$title,$btn,$btnLabel])
    <div id="{{ $type }}-modal" class="modal-overlay hidden">
        <div class="modal-box max-w-sm">
            <h2 class="modal-title mb-4">{{ $title }}</h2>
            <form action="{{ route('stock.movement', $item) }}" method="POST">
                @csrf
                <input type="hidden" name="type" value="{{ $type }}">
                <div class="space-y-3">
                    <div>
                        <label class="form-label">Quantité *</label>
                        <input type="number" name="quantity" min="1" class="form-input" required>
                    </div>
                    @if($type === 'in')
                    <div>
                        <label class="form-label">Prix unitaire (FCFA)</label>
                        <input type="number" name="unit_price" value="{{ $item->unit_price }}" min="0" class="form-input">
                    </div>
                    @endif
                    <div>
                        <label class="form-label">Motif</label>
                        <input type="text" name="reason" class="form-input" placeholder="Motif du mouvement">
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-4">
                    <button type="button" onclick="document.getElementById('{{ $type }}-modal').classList.add('hidden')" class="btn-secondary">Annuler</button>
                    <button type="submit" class="{{ $btn }}">{{ $btnLabel }}</button>
                </div>
            </form>
        </div>
    </div>
    @endforeach
</x-app-layout>
