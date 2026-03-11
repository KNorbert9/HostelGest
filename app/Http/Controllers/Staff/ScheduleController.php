<?php
namespace App\Http\Controllers\Staff;
use App\Http\Controllers\Controller;
use App\Models\{Schedule, Employee};
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index() {
        $weekStart = request('week') ? \Carbon\Carbon::parse(request('week'))->startOfWeek() : now()->startOfWeek();
        $weekEnd   = $weekStart->clone()->endOfWeek();
        $employees = Employee::where('status','active')->with('department')->orderBy('last_name')->get();
        $schedules = \App\Models\Schedule::whereBetween('work_date',[$weekStart,$weekEnd])->get()->groupBy('employee_id');
        return view('staff.schedules.index', compact('weekStart','weekEnd','employees','schedules'));
    }
    public function store(Request $request) {
        $data = $request->validate(['employee_id'=>'required|exists:employees,id','work_date'=>'required|date','start_time'=>'required','end_time'=>'required|after:start_time','shift'=>'required|in:morning,afternoon,night,split']);
        Schedule::updateOrCreate(['employee_id'=>$data['employee_id'],'work_date'=>$data['work_date']],$data);
        return redirect()->back()->with('success','Planning enregistré.');
    }
    public function destroy(Schedule $schedule) { $schedule->delete(); return redirect()->back()->with('success','Horaire supprimé.'); }
}
