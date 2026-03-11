<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Room extends Model
{
    use HasFactory;
    protected $fillable = ['room_type_id','number','floor','description','status','override_price','image','features','notes','is_active'];
    protected $casts = ['features'=>'array','is_active'=>'boolean'];
    public function type() { return $this->belongsTo(RoomType::class, 'room_type_id'); }
    public function reservations() { return $this->hasMany(Reservation::class); }
    public function currentReservation() {
        return $this->hasOne(Reservation::class)->where('status','checked_in');
    }
    public function isAvailableForDates(Carbon $checkIn, Carbon $checkOut): bool {
        return !$this->reservations()
            ->whereNotIn('status',['cancelled','no_show'])
            ->where(function($q) use ($checkIn, $checkOut) {
                $q->whereBetween('check_in_date', [$checkIn, $checkOut->copy()->subDay()])
                  ->orWhereBetween('check_out_date', [$checkIn->copy()->addDay(), $checkOut])
                  ->orWhere(function($q2) use ($checkIn, $checkOut) {
                      $q2->where('check_in_date','<=',$checkIn)->where('check_out_date','>=',$checkOut);
                  });
            })->exists();
    }
    public function getStatusColorAttribute(): string {
        return match($this->status) {
            'available'   => 'green',
            'occupied'    => 'red',
            'cleaning'    => 'yellow',
            'maintenance' => 'orange',
            'reserved'    => 'blue',
            default       => 'gray',
        };
    }
    public function getStatusLabelAttribute(): string {
        return match($this->status) {
            'available'   => 'Disponible',
            'occupied'    => 'Occupée',
            'cleaning'    => 'Nettoyage',
            'maintenance' => 'Maintenance',
            'reserved'    => 'Réservée',
            default       => 'Inconnu',
        };
    }
    public function getPriceAttribute(): float {
        return (float) ($this->override_price ?? $this->type->base_price);
    }
}
