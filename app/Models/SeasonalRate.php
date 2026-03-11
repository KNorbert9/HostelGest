<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class SeasonalRate extends Model
{
    protected $fillable = ['room_type_id','name','start_date','end_date','price','priority','is_active'];
    protected $casts = ['start_date'=>'date','end_date'=>'date','is_active'=>'boolean','price'=>'decimal:2'];
    public function roomType() { return $this->belongsTo(RoomType::class); }
}
