<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class RoomType extends Model
{
    use HasFactory;
    protected $fillable = ['name','slug','description','capacity','base_price','amenities','image','is_active','sort_order'];
    protected $casts = ['amenities'=>'array','is_active'=>'boolean','base_price'=>'decimal:2'];
    public function rooms() { return $this->hasMany(Room::class); }
    public function seasonalRates() { return $this->hasMany(SeasonalRate::class); }
    public function getPriceForDates(Carbon $checkIn, Carbon $checkOut): float {
        $rate = $this->seasonalRates()
            ->where('is_active', true)
            ->where('start_date', '<=', $checkIn)
            ->where('end_date', '>=', $checkOut)
            ->orderByDesc('priority')
            ->first();
        return (float) ($rate?->price ?? $this->base_price);
    }
    public function getAvailableRoomsCount(): int {
        return $this->rooms()->where('status','available')->where('is_active',true)->count();
    }
}
