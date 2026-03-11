<x-app-layout>
    <x-slot name="title">Facture {{ $invoice->invoice_number }}</x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">{{ $invoice->invoice_number }}</h1>
            <p class="page-subtitle">{{ $invoice->client->full_name }}</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('invoices.pdf', $invoice) }}" class="btn-secondary" target="_blank">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Télécharger PDF
            </a>
            <a href="{{ route('invoices.index') }}" class="btn-ghost">Retour</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            {{-- Invoice items --}}
            <div class="card">
                <h3 class="card-title mb-4">Détail de la facture</h3>
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead><tr>
                            <th>Description</th>
                            <th>Qté</th>
                            <th>Prix unitaire</th>
                            <th>Total</th>
                        </tr></thead>
                        <tbody>
                        @foreach($invoice->items as $item)
                        <tr>
                            <td class="text-sm">{{ $item->description }}</td>
                            <td class="text-sm text-center">{{ $item->quantity }}</td>
                            <td class="text-sm text-right">{{ number_format($item->unit_price, 0, ',', ' ') }} FCFA</td>
                            <td class="text-sm text-right font-semibold">{{ number_format($item->total_price, 0, ',', ' ') }} FCFA</td>
                        </tr>
                        @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="border-t-2">
                                <td colspan="3" class="text-right text-sm text-gray-500 py-2">Sous-total</td>
                                <td class="text-right font-semibold">{{ number_format($invoice->subtotal, 0, ',', ' ') }} FCFA</td>
                            </tr>
                            @if($invoice->discount_amount > 0)
                            <tr>
                                <td colspan="3" class="text-right text-sm text-green-600 py-1">Remise</td>
                                <td class="text-right text-green-600">-{{ number_format($invoice->discount_amount, 0, ',', ' ') }} FCFA</td>
                            </tr>
                            @endif
                            <tr>
                                <td colspan="3" class="text-right text-sm text-gray-500 py-1">TVA ({{ $invoice->tax_rate }}%)</td>
                                <td class="text-right">{{ number_format($invoice->tax_amount, 0, ',', ' ') }} FCFA</td>
                            </tr>
                            <tr class="border-t-2 font-bold text-lg">
                                <td colspan="3" class="text-right py-2">TOTAL</td>
                                <td class="text-right text-hotel-700">{{ number_format($invoice->total_amount, 0, ',', ' ') }} FCFA</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            {{-- Payments --}}
            <div class="card">
                <div class="card-header mb-3">
                    <h3 class="card-title">Paiements</h3>
                    @if($invoice->status !== 'paid' && $invoice->status !== 'cancelled')
                    <button onclick="document.getElementById('payment-modal').classList.remove('hidden')" class="btn-primary btn-sm">
                        + Ajouter paiement
                    </button>
                    @endif
                </div>
                @forelse($invoice->payments as $payment)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl mb-2">
                    <div>
                        <p class="font-semibold text-sm text-green-700">{{ number_format($payment->amount, 0, ',', ' ') }} FCFA</p>
                        <p class="text-xs text-gray-500">{{ $payment->method_label }} · {{ $payment->paid_at->format('d/m/Y H:i') }}</p>
                        @if($payment->reference)
                        <p class="text-xs text-gray-400">Réf: {{ $payment->reference }}</p>
                        @endif
                    </div>
                    <span class="badge badge-green">Reçu</span>
                </div>
                @empty
                <p class="text-gray-400 text-sm py-4 text-center">Aucun paiement enregistré</p>
                @endforelse
                <div class="mt-3 pt-3 border-t border-gray-100 flex justify-between text-sm">
                    <span class="text-gray-500">Payé: <strong class="text-green-700">{{ number_format($invoice->paid_amount, 0, ',', ' ') }} FCFA</strong></span>
                    <span class="text-gray-500">Reste: <strong class="{{ $invoice->balance_due > 0 ? 'text-red-600' : 'text-gray-400' }}">{{ number_format($invoice->balance_due, 0, ',', ' ') }} FCFA</strong></span>
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-4">
            <div class="card">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Statut de la facture</h3>
                <span class="badge badge-lg
                    @if($invoice->status==='paid') badge-green
                    @elseif($invoice->status==='partial') badge-yellow
                    @elseif($invoice->status==='draft') badge-gray
                    @else badge-red @endif">
                    {{ $invoice->status_label }}
                </span>
                <div class="mt-4 space-y-1 text-sm text-gray-600">
                    <p>Émise le: {{ $invoice->created_at->format('d/m/Y') }}</p>
                    @if($invoice->reservation)
                    <p>Réservation: <a href="{{ route('reservations.show', $invoice->reservation) }}" class="text-hotel-600 hover:underline">{{ $invoice->reservation->reservation_number }}</a></p>
                    @endif
                </div>
            </div>
            <div class="card">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Client</h3>
                <p class="font-medium">{{ $invoice->client->full_name }}</p>
                <p class="text-sm text-gray-500">{{ $invoice->client->phone }}</p>
                <a href="{{ route('clients.show', $invoice->client) }}" class="text-xs text-hotel-600 hover:underline mt-1 block">Voir le profil</a>
            </div>
        </div>
    </div>

    {{-- Payment Modal --}}
    <div id="payment-modal" class="modal-overlay hidden">
        <div class="modal-box max-w-md">
            <h2 class="modal-title mb-4">Enregistrer un paiement</h2>
            <form action="{{ route('invoices.payment', $invoice) }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="form-label">Montant (FCFA) *</label>
                        <input type="number" name="amount" min="1" max="{{ $invoice->balance_due }}"
                               value="{{ $invoice->balance_due }}" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Mode de paiement *</label>
                        <select name="method" class="form-select" required>
                            @foreach(['cash'=>'Espèces','card'=>'Carte bancaire','mobile_money'=>'Mobile Money','bank_transfer'=>'Virement','cheque'=>'Chèque'] as $v=>$l)
                            <option value="{{ $v }}">{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Référence / Note</label>
                        <input type="text" name="reference" class="form-input" placeholder="N° transaction, note...">
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="document.getElementById('payment-modal').classList.add('hidden')" class="btn-secondary">Annuler</button>
                    <button type="submit" class="btn-success">Valider le paiement</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
