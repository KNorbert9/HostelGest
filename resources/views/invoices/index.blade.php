<x-app-layout>
    <x-slot name="title">Facturation</x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">Facturation</h1>
            <p class="page-subtitle">Factures et paiements</p>
        </div>
    </div>

    {{-- Summary --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6">
        @foreach([
            ['label'=>'Payées',     'value'=>$stats['paid'],     'bg'=>'bg-green-500'],
            ['label'=>'Partielles', 'value'=>$stats['partial'],  'bg'=>'bg-yellow-500'],
            ['label'=>'En attente', 'value'=>$stats['unpaid'],   'bg'=>'bg-red-500'],
            ['label'=>'Ce mois',    'value'=>number_format($stats['month_revenue'],0,',',' ').' FCFA','bg'=>'bg-hotel-600'],
        ] as $s)
        <div class="card p-4">
            <div class="flex items-center gap-3">
                <div class="w-3 h-3 rounded-full {{ $s['bg'] }}"></div>
                <div>
                    <p class="text-sm font-bold text-gray-800">{{ $s['value'] }}</p>
                    <p class="text-xs text-gray-500">{{ $s['label'] }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Filters --}}
    <div class="card mb-4">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <div class="flex-1 min-w-48">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="N° facture, client..." class="form-input py-2">
            </div>
            <select name="status" class="form-select py-2 w-auto" onchange="this.form.submit()">
                <option value="">Tous statuts</option>
                @foreach(['draft'=>'Brouillon','issued'=>'Émise','paid'=>'Payée','partial'=>'Partielle','cancelled'=>'Annulée'] as $v=>$l)
                <option value="{{ $v }}" {{ request('status') === $v ? 'selected' : '' }}>{{ $l }}</option>
                @endforeach
            </select>
            <input type="month" name="month" value="{{ request('month') }}" class="form-input py-2 w-auto" onchange="this.form.submit()">
            <button type="submit" class="btn-secondary">Filtrer</button>
        </form>
    </div>

    <div class="card">
        <div class="table-wrapper">
            <table class="data-table">
                <thead><tr>
                    <th>N° Facture</th>
                    <th>Client</th>
                    <th>Réservation</th>
                    <th>Date</th>
                    <th>Montant</th>
                    <th>Payé</th>
                    <th>Reste</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr></thead>
                <tbody>
                @forelse($invoices as $invoice)
                <tr>
                    <td class="font-mono font-semibold text-hotel-700">{{ $invoice->invoice_number }}</td>
                    <td class="text-sm font-medium">{{ $invoice->client->full_name }}</td>
                    <td class="font-mono text-xs text-gray-500">{{ $invoice->reservation?->reservation_number ?? '—' }}</td>
                    <td class="text-sm">{{ $invoice->created_at->format('d/m/Y') }}</td>
                    <td class="font-semibold text-sm">{{ number_format($invoice->total_amount, 0, ',', ' ') }}</td>
                    <td class="text-sm text-green-700 font-medium">{{ number_format($invoice->paid_amount, 0, ',', ' ') }}</td>
                    <td class="text-sm {{ $invoice->balance_due > 0 ? 'text-red-600 font-bold' : 'text-gray-400' }}">
                        {{ number_format($invoice->balance_due, 0, ',', ' ') }}
                    </td>
                    <td>
                        <span class="badge
                            @if($invoice->status==='paid') badge-green
                            @elseif($invoice->status==='partial') badge-yellow
                            @elseif($invoice->status==='draft') badge-gray
                            @elseif($invoice->status==='cancelled') badge-red
                            @else badge-blue @endif">
                            {{ $invoice->status_label }}
                        </span>
                    </td>
                    <td>
                        <div class="flex items-center gap-1">
                            <a href="{{ route('invoices.show', $invoice) }}" class="btn-icon text-gray-500 hover:bg-gray-100" title="Voir">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                            <a href="{{ route('invoices.pdf', $invoice) }}" class="btn-icon text-red-500 hover:bg-red-50" title="PDF" target="_blank">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center py-10 text-gray-400">Aucune facture</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">{{ $invoices->links() }}</div>
</x-app-layout>
