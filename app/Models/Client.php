<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Client extends Model
{
    use HasFactory;
    protected $fillable = ['first_name','last_name','email','phone','phone_alt','nationality','id_type','id_number','id_expiry','date_of_birth','address','city','country','type','company_name','company_tax','total_spent','stays_count','last_stay','status','notes'];
    protected $casts = ['id_expiry'=>'date','date_of_birth'=>'date','last_stay'=>'date','total_spent'=>'decimal:2'];
    public function reservations() { return $this->hasMany(Reservation::class); }
    public function invoices() { return $this->hasMany(Invoice::class); }
    public function orders() { return $this->hasMany(Order::class); }
    public function getFullNameAttribute(): string { return $this->first_name.' '.$this->last_name; }
    public function getInitialsAttribute(): string {
        return strtoupper(substr($this->first_name,0,1).substr($this->last_name,0,1));
    }
    public function updateTotalSpent(): void {
        $total = $this->invoices()->whereIn('status',['paid','partial'])->sum('paid_amount');
        $count = $this->reservations()->whereIn('status',['checked_in','checked_out'])->count();
        $last  = $this->reservations()->whereIn('status',['checked_in','checked_out'])->latest('check_in_date')->value('check_in_date');
        $this->update(['total_spent'=>$total,'stays_count'=>$count,'last_stay'=>$last]);
    }
    public function isVip(): bool { return $this->status === 'vip'; }
    public function scopeVip($query) { return $query->where('status','vip'); }
    public function scopeActive($query) { return $query->where('status','active'); }
}
