<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class StockItem extends Model
{
    protected $fillable = ['stock_category_id','supplier_id','name','reference','description','unit','current_stock','minimum_stock','unit_price','is_active'];
    protected $casts = ['current_stock'=>'decimal:2','minimum_stock'=>'decimal:2','unit_price'=>'decimal:2','is_active'=>'boolean'];
    public function category() { return $this->belongsTo(StockCategory::class, 'stock_category_id'); }
    public function supplier() { return $this->belongsTo(Supplier::class); }
    public function movements() { return $this->hasMany(StockMovement::class); }
    public function isLowStock(): bool { return $this->current_stock <= $this->minimum_stock; }
    public function getStockPercentAttribute(): float {
        if ($this->minimum_stock <= 0) return 100;
        $pct = ($this->current_stock / ($this->minimum_stock * 2)) * 100;
        return min(100, max(0, $pct));
    }
    public function getStockStatusAttribute(): string {
        if ($this->current_stock <= 0) return 'out';
        if ($this->isLowStock()) return 'low';
        return 'ok';
    }
    public function scopeLowStock($q) { return $q->whereColumn('current_stock','<=','minimum_stock'); }
    public function scopeOutOfStock($q) { return $q->where('current_stock','<=',0); }
    public function addStock(float $qty, float $price, string $reason, int $userId): StockMovement {
        $before = $this->current_stock;
        $this->increment('current_stock', $qty);
        return $this->movements()->create([
            'user_id'=>$userId,'type'=>'in','quantity'=>$qty,'unit_price'=>$price,
            'stock_before'=>$before,'stock_after'=>$before+$qty,
            'reason'=>$reason,'movement_date'=>now(),
        ]);
    }
    public function removeStock(float $qty, string $reason, int $userId): StockMovement {
        $before = $this->current_stock;
        $this->decrement('current_stock', $qty);
        return $this->movements()->create([
            'user_id'=>$userId,'type'=>'out','quantity'=>$qty,
            'stock_before'=>$before,'stock_after'=>max(0,$before-$qty),
            'reason'=>$reason,'movement_date'=>now(),
        ]);
    }
}
