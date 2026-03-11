<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $fillable = ['stock_item_id','user_id','type','quantity','unit_price','stock_before','stock_after','reference','reason','movement_date'];
    protected $casts = ['movement_date'=>'datetime','quantity'=>'decimal:2','stock_before'=>'decimal:2','stock_after'=>'decimal:2'];
    public function item() { return $this->belongsTo(StockItem::class, 'stock_item_id'); }
    public function user() { return $this->belongsTo(User::class); }
    public function getTypeLabelAttribute(): string {
        return match($this->type) {
            'in'         => 'Entree',
            'out'        => 'Sortie',
            'adjustment' => 'Ajustement',
            default      => $this->type,
        };
    }
}
