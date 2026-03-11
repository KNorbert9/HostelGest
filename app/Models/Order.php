<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;
    protected $fillable = ['order_number','restaurant_table_id','reservation_id','client_id','user_id','type','status','subtotal','tax_amount','total_amount','notes','is_invoiced'];
    protected $casts = ['total_amount'=>'decimal:2','is_invoiced'=>'boolean'];
    protected static function booted(): void {
        static::creating(function($o) {
            if (empty($o->order_number)) {
                $o->order_number = 'CMD-'.date('Ymd').'-'.str_pad(static::whereDate('created_at',today())->count()+1,4,'0',STR_PAD_LEFT);
            }
        });
    }
    public function restaurantTable() { return $this->belongsTo(RestaurantTable::class, 'restaurant_table_id'); }
    public function reservation() { return $this->belongsTo(Reservation::class); }
    public function client() { return $this->belongsTo(Client::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function items() { return $this->hasMany(OrderItem::class); }
    public function calculateTotals(): void {
        $sub = $this->items()->sum('total_price');
        $tax = $sub * 0.18;
        $this->update(['subtotal'=>$sub,'tax_amount'=>$tax,'total_amount'=>$sub+$tax]);
    }
    public function getStatusLabelAttribute(): string {
        return match($this->status) {
            'pending'   => 'En attente',
            'preparing' => 'En preparation',
            'ready'     => 'Pret',
            'served'    => 'Servi',
            'cancelled' => 'Annulee',
            default     => $this->status,
        };
    }
}
