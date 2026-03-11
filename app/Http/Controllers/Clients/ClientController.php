<?php
namespace App\Http\Controllers\Clients;
use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $clients = Client::query()
            ->when($request->search, fn($q) => $q->where(function($q) use ($request) {
                $q->where('first_name', 'like', "%{$request->search}%")
                  ->orWhere('last_name',  'like', "%{$request->search}%")
                  ->orWhere('email',      'like', "%{$request->search}%")
                  ->orWhere('phone',      'like', "%{$request->search}%");
            }))
            ->when($request->type,   fn($q) => $q->where('type',   $request->type))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->withCount('reservations as stays_count')
            ->withSum('invoices as total_spent', 'total_amount')
            ->orderBy('last_name')
            ->paginate(20)
            ->withQueryString();

        return view('clients.index', compact('clients'));
    }
    public function create() { return view('clients.create'); }
    public function store(Request $request) {
        $data = $request->validate(['first_name'=>'required','last_name'=>'required','email'=>'nullable|email|unique:clients','phone'=>'nullable','nationality'=>'nullable','id_type'=>'nullable','id_number'=>'nullable','type'=>'required|in:individual,corporate','company_name'=>'nullable|required_if:type,corporate']);
        Client::create($data);
        return redirect()->route('clients.index')->with('success','Client ajouté avec succès.');
    }
    public function show(Client $client)  { return view('clients.show',['client'=>$client->load(['reservations.room','invoices','orders'])]); }
    public function edit(Client $client)  { return view('clients.edit',['client'=>$client]); }
    public function update(Request $request, Client $client) {
        $data = $request->validate(['first_name'=>'required','last_name'=>'required','email'=>'nullable|email|unique:clients,email,'.$client->id,'phone'=>'nullable','nationality'=>'nullable','id_type'=>'nullable','id_number'=>'nullable','status'=>'required|in:active,blacklisted,vip','notes'=>'nullable|string']);
        $client->update($data);
        return redirect()->route('clients.show',$client)->with('success','Client mis à jour.');
    }
    public function destroy(Client $client) { $client->delete(); return redirect()->route('clients.index')->with('success','Client supprimé.'); }
}
