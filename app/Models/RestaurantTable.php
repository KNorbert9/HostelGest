<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class RestaurantTable extends Model
{
    protected $fillable = ['number','capacity','zone','status','is_active'];
    protected $casts = ['is_active'=>'boolean'];
    public function orders() { return $this->hasMany(Order::class); }
    public function currentOrder() { return $this->hasOne(Order::class)->whereIn('status',['pending','preparing','ready'])->latest(); }
    public function getStatusLabelAttribute(): string {
        return match($this->status) {
            'available' => 'Disponible',
            'occupied'  => 'Occupee',
            'reserved'  => 'Reservee',
            'cleaning'  => 'Nettoyage',
            default     => $this->status,
        };
    }
    public function getZoneLabelAttribute(): string {
        return match($this->zone) {
            'restaurant'  => 'Restaurant',
            'bar'         => 'Bar',
            'terrasse'    => 'Terrasse',
            'salon_prive' => 'Salon prive',
            default       => $this->zone,
        };
    }
}
