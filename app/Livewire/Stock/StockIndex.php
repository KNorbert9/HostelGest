<?php
namespace App\Livewire\Stock;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\{StockItem, StockCategory, StockMovement};

class StockIndex extends Component
{
    use WithPagination;
    public string $search = '';
    public string $categoryFilter = '';
    public string $statusFilter = '';
    public bool $showMovementModal = false;
    public int $selectedItemId = 0;
    public string $movementType = 'in';
    public string $quantity = '';
    public string $reason = '';
    public string $unitPrice = '';

    public function updatingSearch(): void { $this->resetPage(); }

    public function openMovement(int $id, string $type = 'in'): void {
        $this->selectedItemId = $id;
        $this->movementType   = $type;
        $this->quantity       = '';
        $this->reason         = '';
        $this->unitPrice      = '';
        $this->showMovementModal = true;
    }

    public function saveMovement(): void {
        $this->validate([
            'quantity'  => 'required|numeric|min:0.01',
            'reason'    => 'nullable|string|max:255',
        ]);
        $item = StockItem::find($this->selectedItemId);
        if ($item) {
            if ($this->movementType === 'in') {
                $item->addStock((float)$this->quantity, (float)($this->unitPrice ?: 0), $this->reason, auth()->id());
            } else {
                $item->removeStock((float)$this->quantity, $this->reason, auth()->id());
            }
            $this->showMovementModal = false;
            $this->dispatch('success', ($this->movementType === 'in' ? 'Entrée' : 'Sortie').' de stock enregistrée.');
        }
    }

    public function render()
    {
        $items = StockItem::with('category','supplier')
            ->where('is_active', true)
            ->when($this->search, fn($q) => $q->where('name','like',"%{$this->search}%"))
            ->when($this->categoryFilter, fn($q) => $q->where('stock_category_id',$this->categoryFilter))
            ->when($this->statusFilter === 'low',  fn($q) => $q->whereColumn('current_stock','<=','minimum_stock'))
            ->when($this->statusFilter === 'out',  fn($q) => $q->where('current_stock','<=',0))
            ->orderBy('name')
            ->paginate(20);

        $totalItems     = StockItem::where('is_active', true)->count();
        $outCount       = StockItem::where('is_active', true)->where('current_stock','<=',0)->count();
        $lowCount       = StockItem::where('is_active', true)->whereColumn('current_stock','<=','minimum_stock')->where('current_stock','>',0)->count();
        $okCount        = $totalItems - $outCount - $lowCount;

        return view('livewire.stock.stock-index', [
            'items'          => $items,
            'categories'     => StockCategory::all(),
            'totalItems'     => $totalItems,
            'lowCount'       => $lowCount,
            'lowStockCount'  => $lowCount,
            'outCount'       => $outCount,
            'okCount'        => max(0, $okCount),
        ]);
    }
}
