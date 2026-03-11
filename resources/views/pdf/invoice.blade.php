<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facture {{ $invoice->invoice_number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1a1a2e; background: #fff; }
        .page { padding: 30px 40px; }

        /* Header */
        .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px solid #1E3A5F; }
        .hotel-name { font-size: 22px; font-weight: bold; color: #1E3A5F; margin-bottom: 4px; }
        .hotel-subtitle { font-size: 10px; color: #B8860B; text-transform: uppercase; letter-spacing: 1px; font-weight: bold; }
        .hotel-info { font-size: 9px; color: #6b7280; margin-top: 6px; line-height: 1.5; }
        .invoice-badge { text-align: right; }
        .invoice-label { font-size: 28px; font-weight: bold; color: #1E3A5F; text-transform: uppercase; letter-spacing: 2px; }
        .invoice-number { font-size: 13px; color: #6b7280; margin-top: 2px; }
        .invoice-date { font-size: 10px; color: #6b7280; margin-top: 2px; }

        /* Client info */
        .billing-section { display: flex; justify-content: space-between; margin-bottom: 24px; gap: 20px; }
        .billing-box { flex: 1; padding: 12px 16px; background: #f8fafc; border-radius: 6px; }
        .billing-label { font-size: 8px; text-transform: uppercase; letter-spacing: 1px; color: #9ca3af; font-weight: bold; margin-bottom: 6px; }
        .billing-name { font-size: 13px; font-weight: bold; color: #1E3A5F; margin-bottom: 2px; }
        .billing-info { font-size: 9px; color: #6b7280; line-height: 1.6; }

        /* Status badge */
        .status-box { display: inline-block; padding: 4px 12px; border-radius: 4px; font-size: 10px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px; }
        .status-paid { background: #d1fae5; color: #065f46; }
        .status-partial { background: #fef3c7; color: #92400e; }
        .status-unpaid { background: #fee2e2; color: #991b1b; }

        /* Table */
        table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        thead th { background: #1E3A5F; color: #fff; padding: 8px 10px; font-size: 9px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; text-align: left; }
        thead th:last-child { text-align: right; }
        thead th:nth-child(2), thead th:nth-child(3) { text-align: center; }
        tbody tr { border-bottom: 1px solid #f1f5f9; }
        tbody tr:nth-child(even) { background: #f8fafc; }
        tbody td { padding: 7px 10px; font-size: 10px; color: #374151; }
        tbody td:last-child { text-align: right; font-weight: 600; }
        tbody td:nth-child(2), tbody td:nth-child(3) { text-align: center; }

        /* Totals */
        .totals { display: flex; justify-content: flex-end; margin-top: 8px; }
        .totals-box { width: 220px; }
        .total-row { display: flex; justify-content: space-between; padding: 3px 0; font-size: 10px; color: #6b7280; }
        .total-row.discount { color: #059669; }
        .total-row.final { border-top: 2px solid #1E3A5F; padding-top: 8px; margin-top: 4px; font-size: 13px; font-weight: bold; color: #1E3A5F; }

        /* Payments */
        .payments-section { margin-top: 20px; padding: 12px; background: #f0fdf4; border-radius: 6px; border-left: 3px solid #16a34a; }
        .payments-title { font-size: 9px; text-transform: uppercase; letter-spacing: 1px; font-weight: bold; color: #15803d; margin-bottom: 6px; }
        .payment-row { display: flex; justify-content: space-between; font-size: 10px; color: #374151; padding: 2px 0; }

        /* Footer */
        .footer { margin-top: 30px; padding-top: 16px; border-top: 1px solid #e5e7eb; display: flex; justify-content: space-between; font-size: 9px; color: #9ca3af; }
        .thank-you { text-align: center; font-size: 12px; color: #1E3A5F; font-weight: bold; margin-top: 20px; }
        .legal { font-size: 8px; color: #9ca3af; text-align: center; margin-top: 6px; }
    </style>
</head>
<body>
<div class="page">
    {{-- Header --}}
    <div class="header">
        <div>
            <div class="hotel-name">{{ config('hotel.name', 'HostelGest') }}</div>
            <div class="hotel-subtitle">Hôtel & Restaurant</div>
            <div class="hotel-info">
                {{ config('hotel.address', 'Abidjan, Côte d\'Ivoire') }}<br>
                Tél: {{ config('hotel.phone', '+225 XX XX XX XX') }}<br>
                Email: {{ config('hotel.email', 'contact@hotel.com') }}
            </div>
        </div>
        <div class="invoice-badge">
            <div class="invoice-label">Facture</div>
            <div class="invoice-number">{{ $invoice->invoice_number }}</div>
            <div class="invoice-date">Émise le {{ $invoice->created_at->format('d/m/Y') }}</div>
            <div style="margin-top: 8px;">
                <span class="status-box {{ $invoice->status === 'paid' ? 'status-paid' : ($invoice->status === 'partial' ? 'status-partial' : 'status-unpaid') }}">
                    {{ $invoice->status_label }}
                </span>
            </div>
        </div>
    </div>

    {{-- Billing info --}}
    <div class="billing-section">
        <div class="billing-box">
            <div class="billing-label">Facturé à</div>
            <div class="billing-name">{{ $invoice->client->full_name }}</div>
            <div class="billing-info">
                @if($invoice->client->email){{ $invoice->client->email }}<br>@endif
                @if($invoice->client->phone){{ $invoice->client->phone }}<br>@endif
                @if($invoice->client->nationality){{ $invoice->client->nationality }}@endif
            </div>
        </div>
        @if($invoice->reservation)
        <div class="billing-box">
            <div class="billing-label">Réservation</div>
            <div class="billing-name">{{ $invoice->reservation->reservation_number }}</div>
            <div class="billing-info">
                Chambre {{ $invoice->reservation->room->number }} — {{ $invoice->reservation->room->type->name }}<br>
                Arrivée: {{ $invoice->reservation->check_in_date->format('d/m/Y') }}<br>
                Départ: {{ $invoice->reservation->check_out_date->format('d/m/Y') }}<br>
                {{ $invoice->reservation->total_nights }} nuit(s)
            </div>
        </div>
        @endif
    </div>

    {{-- Items --}}
    <table>
        <thead>
            <tr>
                <th style="width: 50%">Description</th>
                <th style="width: 10%">Qté</th>
                <th style="width: 20%">Prix unitaire</th>
                <th style="width: 20%">Montant</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $item)
            <tr>
                <td>{{ $item->description }}</td>
                <td>{{ $item->quantity }}</td>
                <td>{{ number_format($item->unit_price, 0, ',', ' ') }} FCFA</td>
                <td>{{ number_format($item->total_price, 0, ',', ' ') }} FCFA</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Totals --}}
    <div class="totals">
        <div class="totals-box">
            <div class="total-row">
                <span>Sous-total HT</span>
                <span>{{ number_format($invoice->subtotal, 0, ',', ' ') }} FCFA</span>
            </div>
            @if($invoice->discount_amount > 0)
            <div class="total-row discount">
                <span>Remise</span>
                <span>-{{ number_format($invoice->discount_amount, 0, ',', ' ') }} FCFA</span>
            </div>
            @endif
            <div class="total-row">
                <span>TVA ({{ $invoice->tax_rate }}%)</span>
                <span>{{ number_format($invoice->tax_amount, 0, ',', ' ') }} FCFA</span>
            </div>
            <div class="total-row final">
                <span>TOTAL TTC</span>
                <span>{{ number_format($invoice->total_amount, 0, ',', ' ') }} FCFA</span>
            </div>
        </div>
    </div>

    {{-- Payments --}}
    @if($invoice->payments->count())
    <div class="payments-section">
        <div class="payments-title">Paiements reçus</div>
        @foreach($invoice->payments as $payment)
        <div class="payment-row">
            <span>{{ $payment->method_label }} — {{ $payment->paid_at->format('d/m/Y H:i') }}{{ $payment->reference ? ' (Réf: '.$payment->reference.')' : '' }}</span>
            <span style="font-weight: bold; color: #15803d;">{{ number_format($payment->amount, 0, ',', ' ') }} FCFA</span>
        </div>
        @endforeach
        @if($invoice->balance_due > 0)
        <div class="payment-row" style="margin-top: 6px; padding-top: 4px; border-top: 1px solid #86efac; font-weight: bold; color: #dc2626;">
            <span>Solde restant dû</span>
            <span>{{ number_format($invoice->balance_due, 0, ',', ' ') }} FCFA</span>
        </div>
        @endif
    </div>
    @endif

    {{-- Footer --}}
    <div class="thank-you">Merci de votre confiance !</div>
    <div class="legal">
        Cette facture a été générée automatiquement — {{ config('hotel.name') }} — Abidjan, Côte d'Ivoire
    </div>
    <div class="footer">
        <span>{{ $invoice->invoice_number }}</span>
        <span>Généré le {{ now()->format('d/m/Y à H:i') }}</span>
        <span>Page 1/1</span>
    </div>
</div>
</body>
</html>
