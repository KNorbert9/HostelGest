<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = ['employee_id','work_date','start_time','end_time','shift','notes'];
    protected $casts = ['work_date'=>'date'];
    public function employee() { return $this->belongsTo(Employee::class); }
    public function getShiftLabelAttribute(): string {
        return match($this->shift) {
            'morning'   => 'Matin',
            'afternoon' => 'Apres-midi',
            'night'     => 'Nuit',
            'split'     => 'Coupe',
            default     => $this->shift,
        };
    }
    public function getDurationHoursAttribute(): float {
        $start = \Carbon\Carbon::parse($this->start_time);
        $end   = \Carbon\Carbon::parse($this->end_time);
        return $end->diffInMinutes($start) / 60;
    }
}
