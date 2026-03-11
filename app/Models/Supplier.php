<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = ['name','contact_person','email','phone','address','is_active','notes'];
    protected $casts = ['is_active'=>'boolean'];
    public function stockItems() { return $this->hasMany(StockItem::class); }
}
