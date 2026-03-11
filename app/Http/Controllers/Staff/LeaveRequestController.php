<?php
namespace App\Http\Controllers\Staff;
use App\Http\Controllers\Controller;
use App\Models\{LeaveRequest, Employee};
use Illuminate\Http\Request;

class LeaveRequestController extends Controller
{
    public function index() {
        $pendingLeaves = LeaveRequest::with('employee')->where('status','pending')->latest()->get();
        $leaves = LeaveRequest::with('employee')->when(request('status'), fn($q) => $q->where('status', request('status')))->latest()->paginate(20);
        return view('staff.leaves.index', compact('pendingLeaves','leaves'));
    }
    public function create() { return view('staff.leaves.create',['employees'=>Employee::active()->with('department')->orderBy('last_name')->get()]); }
    public function store(Request $request) {
        $data = $request->validate(['employee_id'=>'required|exists:employees,id','type'=>'required|in:annual,sick,emergency,maternity,paternity,unpaid','start_date'=>'required|date','end_date'=>'required|date|after_or_equal:start_date','reason'=>'nullable|string']);
        LeaveRequest::create($data);
        return redirect()->route('staff.leaves.index')->with('success','Demande soumise.');
    }
    public function show(LeaveRequest $leave)  { return view('staff.leaves.show',['leave'=>$leave->load('employee','approvedBy')]); }
    public function edit(LeaveRequest $leave)  { return view('staff.leaves.edit',['leave'=>$leave,'employees'=>Employee::active()->get()]); }
    public function update(Request $request, LeaveRequest $leave) { $leave->update($request->only(['type','start_date','end_date','reason'])); return redirect()->back()->with('success','Demande mise à jour.'); }
    public function destroy(LeaveRequest $leave) { $leave->update(['status'=>'cancelled']); return redirect()->route('staff.leaves.index')->with('success','Demande annulée.'); }
    public function approve(LeaveRequest $leave) { $leave->update(['status'=>'approved','approved_by'=>auth()->id()]); return redirect()->back()->with('success','Congé approuvé.'); }
    public function reject(Request $request, LeaveRequest $leave) {
        $leave->update(['status'=>'rejected','approved_by'=>auth()->id(),'rejection_reason'=>$request->reason??'']);
        return redirect()->back()->with('success','Congé refusé.');
    }
}
