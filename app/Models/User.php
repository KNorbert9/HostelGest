<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Activitylog\Traits\CausesActivity;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles, CausesActivity;
    protected $fillable = ['name','email','password','phone','avatar','is_active'];
    protected $hidden = ['password','remember_token'];
    protected function casts(): array {
        return ['email_verified_at'=>'datetime','password'=>'hashed','is_active'=>'boolean'];
    }
    public function reservations() { return $this->hasMany(Reservation::class); }
    public function invoices() { return $this->hasMany(Invoice::class); }
    public function orders() { return $this->hasMany(Order::class); }
    public function employee() { return $this->hasOne(Employee::class); }
    public function getFullNameAttribute() { return $this->name; }
    public function getAvatarUrlAttribute() {
        return $this->avatar ? asset('storage/'.$this->avatar) : null;
    }
}
