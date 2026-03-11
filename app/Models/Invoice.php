<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Invoice extends Model
{
    use HasFactory;
    protected $fillable = ['invoice_number','reservation_id','client_id','user_id','type','status','issue_date','due_date','subtotal','tax_rate','tax_amount','discount_amount','total_amount','paid_amount','balance_due','notes'];
    protected $casts = ['issue_date'=>'date','due_date'=>'date','total_amount'=>'decimal:2','paid_amount'=>'decimal:2','balance_due'=>'decimal:2'];
    protected static function booted(): void {
        static::creating(function($inv) {
            if (empty($inv->invoice_number)) {
                $inv->invoice_number = 'FAC-'.date('Y').'-'.str_pad(static::whereYear('created_at',date('Y'))->count()+1,5,'0',STR_PAD_LEFT);
            }
        });
    }
    public function reservation() { return $this->belongsTo(Reservation::class); }
    public function client() { return $this->belongsTo(Client::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function items() { return $this->hasMany(InvoiceItem::class); }
    public function payments() { return $this->hasMany(Payment::class); }
    public function recalculate(): void {
        $paid = $this->payments()->sum('amount');
        $balance = max(0, $this->total_amount - $paid);
        $status = $paid <= 0 ? 'issued' : ($balance <= 0 ? 'paid' : 'partial');
        $this->update(['paid_amount'=>$paid,'balance_due'=>$balance,'status'=>$status]);
    }
    public function getStatusLabelAttribute(): string {
        return match($this->status) {
            'draft'     => 'Brouillon',
            'issued'    => 'Emise',
            'paid'      => 'Payée',
            'partial'   => 'Partielle',
            'cancelled' => 'Annulée',
            'refunded'  => 'Remboursée',
            default     => $this->status,
        };
    }
    public function getStatusColorAttribute(): string {
        return match($this->status) {
            'paid'      => 'green',
            'partial'   => 'yellow',
            'issued'    => 'blue',
            'cancelled' => 'red',
            default     => 'gray',
        };
    }
    public function scopePaid($q) { return $q->where('status','paid'); }
    public function scopeUnpaid($q) { return $q->whereIn('status',['issued','partial']); }
}
