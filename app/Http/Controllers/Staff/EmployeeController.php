<?php
namespace App\Http\Controllers\Staff;
use App\Http\Controllers\Controller;
use App\Models\{Employee, Department};
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index() {
        $employees   = Employee::with('department')->where('status', request('status', 'active'))->when(request('department'), fn($q) => $q->where('department_id', request('department')))->when(request('search'), fn($q) => $q->where(fn($q) => $q->where('first_name','like','%'.request('search').'%')->orWhere('last_name','like','%'.request('search').'%')))->paginate(20);
        $departments = Department::withCount(['employees as active_employees_count' => fn($q) => $q->where('status','active')])->get();
        $totalCount  = Employee::where('status','active')->count();
        return view('staff.employees.index', compact('employees','departments','totalCount'));
    }
    public function create()      { return view('staff.employees.create', ['departments'=>Department::where('is_active',true)->get()]); }
    public function store(Request $request) {
        $data = $request->validate(['first_name'=>'required','last_name'=>'required','department_id'=>'required|exists:departments,id','position'=>'required','hire_date'=>'required|date','contract_type'=>'required|in:cdi,cdd,temporary,intern','salary'=>'nullable|numeric']);
        Employee::create($data);
        return redirect()->route('staff.employees.index')->with('success','Employé ajouté.');
    }
    public function show(Employee $employee) { return view('staff.employees.show',['employee'=>$employee->load(['department','schedules','leaveRequests'])]); }
    public function edit(Employee $employee) { return view('staff.employees.edit',['employee'=>$employee,'departments'=>Department::where('is_active',true)->get()]); }
    public function update(Request $request, Employee $employee) {
        $data = $request->validate(['first_name'=>'required','last_name'=>'required','department_id'=>'required|exists:departments,id','position'=>'required','hire_date'=>'required|date','contract_type'=>'required|in:cdi,cdd,temporary,intern','salary'=>'nullable|numeric','status'=>'required|in:active,inactive,suspended']);
        $employee->update($data);
        return redirect()->route('staff.employees.show',$employee)->with('success','Employé mis à jour.');
    }
    public function destroy(Employee $employee) { $employee->update(['status'=>'inactive']); return redirect()->route('staff.employees.index')->with('success','Employé désactivé.'); }
}
