<?php
namespace App\Http\Controllers\Rooms;
use App\Http\Controllers\Controller;
use App\Models\{Room, RoomType};
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index() {
        return view('rooms.index');
    }
    public function create() {
        return view('rooms.create', ['types' => RoomType::where('is_active',true)->orderBy('sort_order')->get()]);
    }
    public function store(Request $request) {
        $data = $request->validate([
            'room_type_id'   => 'required|exists:room_types,id',
            'number'         => 'required|unique:rooms',
            'floor'          => 'required|integer|min:0',
            'status'         => 'required|in:available,cleaning,maintenance',
            'override_price' => 'nullable|numeric|min:0',
            'description'    => 'nullable|string',
            'notes'          => 'nullable|string',
        ]);
        $data['is_active'] = true;
        Room::create($data);
        return redirect()->route('rooms.index')->with('success', 'Chambre créée avec succès.');
    }
    public function show(Room $room) {
        return view('rooms.show', ['room'=>$room->load(['type','reservations.client'=>fn($q)=>$q->latest()->take(10)])]);
    }
    public function edit(Room $room) {
        return view('rooms.edit', ['room'=>$room,'types'=>RoomType::where('is_active',true)->orderBy('sort_order')->get()]);
    }
    public function update(Request $request, Room $room) {
        $data = $request->validate(['room_type_id'=>'required|exists:room_types,id','number'=>'required|unique:rooms,number,'.$room->id,'floor'=>'required|integer','description'=>'nullable|string','notes'=>'nullable|string','is_active'=>'boolean']);
        $room->update($data);
        return redirect()->route('rooms.index')->with('success','Chambre mise à jour.');
    }
    public function destroy(Room $room) {
        $room->update(['is_active'=>false]);
        return redirect()->route('rooms.index')->with('success','Chambre désactivée.');
    }
    public function updateStatus(Request $request, Room $room) {
        $request->validate(['status'=>'required|in:available,occupied,cleaning,maintenance,reserved']);
        $room->update(['status'=>$request->status]);
        return response()->json(['success'=>true,'status'=>$room->status,'label'=>$room->status_label]);
    }
}
