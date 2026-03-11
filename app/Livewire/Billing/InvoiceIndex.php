<?php

namespace App\Livewire\Billing;

use App\Models\Invoice;
use Livewire\Component;
use Livewire\WithPagination;

class InvoiceIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $statusFilter = '';
    public string $monthFilter = '';

    public function render()
    {
        $invoices = Invoice::with(['client', 'reservation'])
            ->when($this->search, fn($q) => $q->where(fn($q) =>
                $q->where('invoice_number', 'like', "%{$this->search}%")
                  ->orWhereHas('client', fn($q) => $q->where('first_name', 'like', "%{$this->search}%")
                      ->orWhere('last_name', 'like', "%{$this->search}%"))
            ))
            ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
            ->when($this->monthFilter, fn($q) => $q->whereYear('created_at', substr($this->monthFilter, 0, 4))
                ->whereMonth('created_at', substr($this->monthFilter, 5, 2)))
            ->latest()
            ->paginate(20);

        $stats = [
            'paid'          => Invoice::where('status', 'paid')->count(),
            'partial'       => Invoice::where('status', 'partial')->count(),
            'unpaid'        => Invoice::where('status', 'issued')->count(),
            'month_revenue' => Invoice::where('status', 'paid')
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('total_amount'),
        ];

        return view('livewire.billing.invoice-index', compact('invoices', 'stats'));
    }
}
