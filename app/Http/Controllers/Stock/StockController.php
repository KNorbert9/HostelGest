<?php
namespace App\Http\Controllers\Stock;
use App\Http\Controllers\Controller;
use App\Models\{StockItem, StockCategory, Supplier};
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index()   { return view('stock.index'); }
    public function alerts()  {
        $outOfStock = StockItem::where('current_stock',0)->where('is_active',true)->with('category')->get();
        $lowStock   = StockItem::where('current_stock','>',0)->whereColumn('current_stock','<=','minimum_stock')->where('is_active',true)->with('category')->get();
        return view('stock.alerts', compact('outOfStock','lowStock'));
    }
    public function create()  { return view('stock.create',['categories'=>StockCategory::all(),'suppliers'=>Supplier::where('is_active',true)->get()]); }
    public function store(Request $request) {
        $data = $request->validate(['stock_category_id'=>'required|exists:stock_categories,id','name'=>'required','unit'=>'required','current_stock'=>'required|numeric|min:0','minimum_stock'=>'required|numeric|min:0','unit_price'=>'required|numeric|min:0','supplier_id'=>'nullable|exists:suppliers,id']);
        StockItem::create(array_merge($data,['is_active'=>true]));
        return redirect()->route('stock.index')->with('success','Article de stock ajouté.');
    }
    public function show(StockItem $stock) {
        $movements = $stock->movements()->with('user')->orderByDesc('movement_date')->paginate(20);
        return view('stock.show', ['item' => $stock->load(['category','supplier']), 'movements' => $movements]);
    }
    public function edit(StockItem $stock) { return view('stock.edit',['item'=>$stock,'categories'=>StockCategory::all(),'suppliers'=>Supplier::where('is_active',true)->get()]); }
    public function update(Request $request, StockItem $stock) {
        $data = $request->validate(['stock_category_id'=>'required|exists:stock_categories,id','name'=>'required','unit'=>'required','minimum_stock'=>'required|numeric|min:0','unit_price'=>'required|numeric|min:0','supplier_id'=>'nullable|exists:suppliers,id']);
        $stock->update($data);
        return redirect()->route('stock.index')->with('success','Article mis à jour.');
    }
    public function destroy(StockItem $stock) { $stock->update(['is_active'=>false]); return redirect()->route('stock.index')->with('success','Article désactivé.'); }
    public function addMovement(Request $request, StockItem $item) {
        $data = $request->validate(['type'=>'required|in:in,out,adjustment','quantity'=>'required|numeric|min:0.01','reason'=>'nullable|string','unit_price'=>'nullable|numeric']);
        if ($data['type'] === 'in')  $item->addStock($data['quantity'],$data['unit_price']??0,$data['reason']??'',auth()->id());
        if ($data['type'] === 'out') $item->removeStock($data['quantity'],$data['reason']??'',auth()->id());
        return redirect()->back()->with('success','Mouvement de stock enregistré.');
    }
}
