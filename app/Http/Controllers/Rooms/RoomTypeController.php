<?php
namespace App\Http\Controllers\Rooms;
use App\Http\Controllers\Controller;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RoomTypeController extends Controller
{
    public function index()  { return view('rooms.types.index', ['types'=>RoomType::withCount('rooms')->orderBy('sort_order')->get()]); }
    public function create() { return view('rooms.types.create'); }
    public function store(Request $request) {
        $data = $request->validate([
            'name'         => 'required|unique:room_types',
            'description'  => 'nullable|string',
            'capacity'     => 'required|integer|min:1',
            'base_price'   => 'required|numeric|min:0',
            'sort_order'   => 'nullable|integer|min:0',
            'amenities_str'=> 'nullable|string',
        ]);
        $data['slug']      = Str::slug($data['name']);
        $data['amenities'] = $this->parseAmenities($data['amenities_str'] ?? '');
        unset($data['amenities_str']);
        RoomType::create($data);
        return redirect()->route('room-types.index')->with('success', 'Type de chambre créé.');
    }
    public function show(RoomType $roomType) { return view('rooms.types.show',['type'=>$roomType->load('rooms')]); }
    public function edit(RoomType $roomType) { return view('rooms.types.edit',['type'=>$roomType]); }
    public function update(Request $request, RoomType $roomType) {
        $data = $request->validate([
            'name'         => 'required|unique:room_types,name,'.$roomType->id,
            'description'  => 'nullable|string',
            'capacity'     => 'required|integer|min:1',
            'base_price'   => 'required|numeric|min:0',
            'sort_order'   => 'nullable|integer|min:0',
            'amenities_str'=> 'nullable|string',
            'is_active'    => 'nullable|boolean',
        ]);
        $data['amenities'] = $this->parseAmenities($data['amenities_str'] ?? '');
        $data['is_active'] = $request->boolean('is_active');
        unset($data['amenities_str']);
        $roomType->update($data);
        return redirect()->route('room-types.index')->with('success', 'Type mis à jour.');
    }

    private function parseAmenities(string $str): array
    {
        if (empty(trim($str))) return [];
        return array_values(array_filter(array_map('trim', explode(',', $str))));
    }
    public function destroy(RoomType $roomType) { $roomType->update(['is_active'=>false]); return redirect()->route('room-types.index')->with('success','Type désactivé.'); }
}
