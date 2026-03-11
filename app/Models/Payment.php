<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['invoice_id','user_id','amount','method','reference','paid_at','notes'];
    protected $casts = ['paid_at'=>'datetime','amount'=>'decimal:2'];
    public function invoice() { return $this->belongsTo(Invoice::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function getMethodLabelAttribute(): string {
        return match($this->method) {
            'cash'          => 'Especes',
            'card'          => 'Carte bancaire',
            'mobile_money'  => 'Mobile Money',
            'bank_transfer' => 'Virement bancaire',
            'cheque'        => 'Cheque',
            default         => 'Autre',
        };
    }
}
