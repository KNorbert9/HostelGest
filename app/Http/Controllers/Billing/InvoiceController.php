<?php
namespace App\Http\Controllers\Billing;
use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Services\InvoiceService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function __construct(private InvoiceService $service) {}
    public function index() {
        $invoices = Invoice::with(['client','reservation'])->when(request('search'), fn($q) => $q->where('invoice_number','like','%'.request('search').'%')->orWhereHas('client', fn($q) => $q->where('first_name','like','%'.request('search').'%')->orWhere('last_name','like','%'.request('search').'%')))->when(request('status'), fn($q) => $q->where('status', request('status')))->latest()->paginate(20);
        $stats = ['paid' => Invoice::where('status','paid')->count(), 'partial' => Invoice::where('status','partial')->count(), 'unpaid' => Invoice::where('status','issued')->count(), 'month_revenue' => Invoice::where('status','paid')->whereMonth('created_at',now()->month)->whereYear('created_at',now()->year)->sum('total_amount')];
        return view('invoices.index', compact('invoices','stats'));
    }
    public function show(Invoice $invoice) {
        return view('invoices.show', ['invoice'=>$invoice->load(['client','reservation.room','items','payments'])]);
    }
    public function pdf(Invoice $invoice) {
        $invoice->load(['client','reservation.room.type','items','payments']);
        $pdf = Pdf::loadView('pdf.invoice', ['invoice'=>$invoice,'hotel'=>\App\Models\HotelSetting::getGroup('general')])->setPaper('a4');
        return $pdf->download("facture-{$invoice->invoice_number}.pdf");
    }
    public function addPayment(Request $request, Invoice $invoice) {
        $data = $request->validate(['amount'=>'required|numeric|min:0.01','method'=>'required|in:cash,card,mobile_money,bank_transfer,cheque,other','reference'=>'nullable|string','notes'=>'nullable|string']);
        $this->service->addPayment($invoice, $data);
        return redirect()->back()->with('success','Paiement enregistré avec succès.');
    }
    public function destroy(Invoice $invoice) {
        $invoice->update(['status'=>'cancelled']);
        return redirect()->route('invoices.index')->with('success','Facture annulée.');
    }
}
