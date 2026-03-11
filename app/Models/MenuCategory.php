<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class MenuCategory extends Model
{
    protected $fillable = ['name','icon','is_active','sort_order'];
    protected $casts = ['is_active'=>'boolean'];
    public function items() { return $this->hasMany(MenuItem::class); }
    public function availableItems() { return $this->hasMany(MenuItem::class)->where('is_available',true); }
}
