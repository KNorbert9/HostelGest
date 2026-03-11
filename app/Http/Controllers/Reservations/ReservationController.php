<?php
namespace App\Http\Controllers\Reservations;
use App\Http\Controllers\Controller;
use App\Models\{Reservation, Room, Client, RoomType};
use App\Services\ReservationService;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function __construct(private ReservationService $service) {}
    public function index() { return view('reservations.index'); }
    public function create() {
        $availableRooms = Room::where('status','available')->with('type')->orderBy('number')->get();
        return view('reservations.create', [
            'clients'        => Client::orderBy('last_name')->get(),
            'availableRooms' => $availableRooms,
        ]);
    }
    public function store(Request $request) {
        $data = $request->validate([
            'client_id'      => 'required|exists:clients,id',
            'room_id'        => 'required|exists:rooms,id',
            'check_in_date'  => 'required|date|after_or_equal:today',
            'check_out_date' => 'required|date|after:check_in_date',
            'adults'         => 'required|integer|min:1',
            'children'       => 'nullable|integer|min:0',
            'special_requests'=>'nullable|string',
            'source'         => 'required|in:direct,phone,online,agency',
        ]);
        $reservation = $this->service->create($data);
        return redirect()->route('reservations.show',$reservation)->with('success','Réservation créée avec succès.');
    }
    public function show(Reservation $reservation) {
        return view('reservations.show', ['reservation'=>$reservation->load(['client','room.type','invoices','orders'])]);
    }
    public function edit(Reservation $reservation) {
        return view('reservations.edit', ['reservation'=>$reservation,'clients'=>Client::orderBy('last_name')->get(),'rooms'=>Room::with('type')->where('is_active',true)->get()]);
    }
    public function update(Request $request, Reservation $reservation) {
        $data = $request->validate(['check_in_date'=>'required|date','check_out_date'=>'required|date|after:check_in_date','adults'=>'required|integer|min:1','children'=>'nullable|integer|min:0','special_requests'=>'nullable|string','notes'=>'nullable|string']);
        $reservation->update($data);
        return redirect()->route('reservations.show',$reservation)->with('success','Réservation mise à jour.');
    }
    public function destroy(Reservation $reservation) {
        $this->service->cancel($reservation);
        return redirect()->route('reservations.index')->with('success','Réservation annulée.');
    }
    public function checkIn(Reservation $reservation) {
        $this->service->checkIn($reservation);
        return redirect()->back()->with('success','Check-in effectué avec succès.');
    }
    public function checkOut(Reservation $reservation) {
        $invoice = $this->service->checkOut($reservation);
        return redirect()->route('invoices.show',$invoice)->with('success','Check-out effectué. Facture générée.');
    }
    public function cancel(Reservation $reservation) {
        $this->service->cancel($reservation);
        return redirect()->back()->with('success','Réservation annulée.');
    }
}
