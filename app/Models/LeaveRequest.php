<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class LeaveRequest extends Model
{
    protected $fillable = ['employee_id','approved_by','type','start_date','end_date','days','reason','status','rejection_reason'];
    protected $casts = ['start_date'=>'date','end_date'=>'date'];
    protected static function booted(): void {
        static::creating(function($lr) {
            if (empty($lr->days)) {
                $start = \Carbon\Carbon::parse($lr->start_date);
                $end   = \Carbon\Carbon::parse($lr->end_date);
                $lr->days = $start->diffInDays($end) + 1;
            }
        });
    }
    public function employee() { return $this->belongsTo(Employee::class); }
    public function approvedBy() { return $this->belongsTo(User::class, 'approved_by'); }
    public function getTypeLabelAttribute(): string {
        return match($this->type) {
            'annual'    => 'Conge annuel',
            'sick'      => 'Conge maladie',
            'emergency' => "Conge d'urgence",
            'maternity' => 'Conge maternite',
            'paternity' => 'Conge paternite',
            'unpaid'    => 'Conge sans solde',
            default     => $this->type,
        };
    }
    public function scopePending($q) { return $q->where('status','pending'); }
}
