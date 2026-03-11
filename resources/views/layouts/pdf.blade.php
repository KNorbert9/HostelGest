<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Document' }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 11px;
            color: #374151;
            background: #ffffff;
        }
        .page { padding: 30px 35px; }

        /* Header */
        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #1E3A5F;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }
        .hotel-info h1 { font-size: 20px; font-weight: 700; color: #1E3A5F; }
        .hotel-info p { color: #6B7280; font-size: 10px; line-height: 1.6; }
        .invoice-meta { text-align: right; }
        .invoice-meta .invoice-number {
            font-size: 16px; font-weight: 700; color: #1E3A5F;
            background: #EEF2FF; padding: 6px 14px; border-radius: 6px; display: inline-block;
        }
        .invoice-meta .meta-item { font-size: 10px; color: #6B7280; margin-top: 4px; }
        .invoice-meta .status-badge {
            display: inline-block; padding: 3px 10px; border-radius: 20px;
            font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;
            margin-top: 6px;
        }
        .status-paid     { background: #D1FAE5; color: #065F46; }
        .status-partial  { background: #FEF3C7; color: #92400E; }
        .status-unpaid   { background: #FEE2E2; color: #991B1B; }

        /* Client info */
        .parties {
            display: flex; gap: 20px; margin-bottom: 20px;
        }
        .party-card {
            flex: 1; background: #F9FAFB; border: 1px solid #E5E7EB;
            border-radius: 8px; padding: 12px 14px;
        }
        .party-card h3 {
            font-size: 9px; font-weight: 700; color: #9CA3AF;
            text-transform: uppercase; letter-spacing: 0.8px; margin-bottom: 8px;
        }
        .party-card p { font-size: 11px; line-height: 1.7; color: #374151; }
        .party-card .name { font-weight: 700; font-size: 12px; color: #111827; }

        /* Reservation details */
        .stay-info {
            display: flex; gap: 10px; margin-bottom: 20px;
        }
        .stay-detail {
            flex: 1; background: #1E3A5F; color: #fff;
            border-radius: 8px; padding: 10px 12px; text-align: center;
        }
        .stay-detail .label { font-size: 9px; opacity: 0.7; text-transform: uppercase; letter-spacing: 0.5px; }
        .stay-detail .value { font-size: 13px; font-weight: 700; margin-top: 2px; }

        /* Table */
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        thead { background: #1E3A5F; }
        thead th {
            color: #fff; font-size: 9px; font-weight: 600;
            text-transform: uppercase; letter-spacing: 0.5px;
            padding: 9px 12px; text-align: left;
        }
        thead th:last-child { text-align: right; }
        tbody tr { border-bottom: 1px solid #F3F4F6; }
        tbody tr:nth-child(even) { background: #F9FAFB; }
        tbody td { padding: 9px 12px; font-size: 11px; }
        tbody td:last-child { text-align: right; font-weight: 600; }

        /* Totals */
        .totals { width: 250px; margin-left: auto; }
        .totals-row {
            display: flex; justify-content: space-between;
            padding: 5px 0; font-size: 11px; border-bottom: 1px solid #F3F4F6;
        }
        .totals-row.total {
            font-weight: 700; font-size: 13px; color: #1E3A5F;
            border-bottom: 2px solid #1E3A5F; padding: 8px 0;
        }
        .totals-row.balance { color: #B8860B; font-weight: 700; font-size: 12px; }

        /* Footer */
        .pdf-footer {
            margin-top: 30px; border-top: 1px solid #E5E7EB;
            padding-top: 15px; text-align: center;
        }
        .pdf-footer p { font-size: 9px; color: #9CA3AF; line-height: 1.8; }
        .pdf-footer .thank-you { font-size: 12px; font-weight: 600; color: #1E3A5F; margin-bottom: 5px; }
    </style>
</head>
<body>
<div class="page">
    {{ $slot }}
</div>
</body>
</html>
