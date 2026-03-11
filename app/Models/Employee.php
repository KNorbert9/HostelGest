<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Employee extends Model
{
    use HasFactory;
    protected $fillable = ['user_id','department_id','employee_number','first_name','last_name','email','phone','position','hire_date','end_date','salary','contract_type','status','photo','notes'];
    protected $casts = ['hire_date'=>'date','end_date'=>'date','salary'=>'decimal:2'];
    protected static function booted(): void {
        static::creating(function($e) {
            if (empty($e->employee_number)) {
                $e->employee_number = 'EMP-'.str_pad(static::count()+1,4,'0',STR_PAD_LEFT);
            }
        });
    }
    public function user() { return $this->belongsTo(User::class); }
    public function department() { return $this->belongsTo(Department::class); }
    public function schedules() { return $this->hasMany(Schedule::class); }
    public function leaveRequests() { return $this->hasMany(LeaveRequest::class); }
    public function getFullNameAttribute(): string { return $this->first_name.' '.$this->last_name; }
    public function getContractLabelAttribute(): string {
        return match($this->contract_type) {
            'cdi'       => 'CDI',
            'cdd'       => 'CDD',
            'temporary' => 'Temporaire',
            'intern'    => 'Stagiaire',
            default     => $this->contract_type,
        };
    }
    public function scopeActive($q) { return $q->where('status','active'); }
}
