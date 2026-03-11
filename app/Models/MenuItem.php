<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $fillable = ['menu_category_id','name','description','price','image','is_available','sort_order'];
    protected $casts = ['is_available'=>'boolean','price'=>'decimal:2'];
    public function category() { return $this->belongsTo(MenuCategory::class, 'menu_category_id'); }
    public function orderItems() { return $this->hasMany(OrderItem::class); }
    public function scopeAvailable($q) { return $q->where('is_available',true); }
}
