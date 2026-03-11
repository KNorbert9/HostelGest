<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Reservation extends Model
{
    use HasFactory, LogsActivity;
    protected $fillable = ['reservation_number','client_id','room_id','user_id','check_in_date','check_out_date','actual_check_in','actual_check_out','adults','children','total_nights','room_price_per_night','subtotal','tax_amount','discount_amount','total_amount','deposit_amount','status','source','special_requests','notes'];
    protected $casts = ['check_in_date'=>'date','check_out_date'=>'date','actual_check_in'=>'datetime','actual_check_out'=>'datetime','total_amount'=>'decimal:2','tax_amount'=>'decimal:2'];
    public function getActivitylogOptions(): LogOptions {
        return LogOptions::defaults()->logFillable()->useLogName('reservations');
    }
    protected static function booted(): void {
        static::creating(function($res) {
            if (empty($res->reservation_number)) {
                $res->reservation_number = 'RES-'.date('Y').'-'.str_pad(static::whereYear('created_at',date('Y'))->count()+1, 5,'0',STR_PAD_LEFT);
            }
        });
    }
    public function client() { return $this->belongsTo(Client::class); }
    public function room() { return $this->belongsTo(Room::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function invoices() { return $this->hasMany(Invoice::class); }
    public function orders() { return $this->hasMany(Order::class); }
    public function getNightsCountAttribute(): int {
        return (int) $this->check_in_date->diffInDays($this->check_out_date);
    }
    public function getStatusLabelAttribute(): string {
        return match($this->status) {
            'pending'     => 'En attente',
            'confirmed'   => 'Confirmée',
            'checked_in'  => 'Arrivée',
            'checked_out' => 'Départ',
            'cancelled'   => 'Annulée',
            'no_show'     => 'Non présenté',
            default       => $this->status,
        };
    }
    public function getStatusColorAttribute(): string {
        return match($this->status) {
            'pending'     => 'yellow',
            'confirmed'   => 'blue',
            'checked_in'  => 'green',
            'checked_out' => 'gray',
            'cancelled'   => 'red',
            'no_show'     => 'orange',
            default       => 'gray',
        };
    }
    public function scopePending($q) { return $q->where('status','pending'); }
    public function scopeActive($q) { return $q->whereIn('status',['confirmed','checked_in']); }
    public function scopeToday($q) { return $q->whereDate('check_in_date', today()); }
    public function scopeCheckingOutToday($q) { return $q->whereDate('check_out_date', today())->where('status','checked_in'); }
}
