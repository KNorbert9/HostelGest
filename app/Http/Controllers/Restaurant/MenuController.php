<?php
namespace App\Http\Controllers\Restaurant;
use App\Http\Controllers\Controller;
use App\Models\{MenuItem, MenuCategory};
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $categories = MenuCategory::where('is_active', true)
            ->orderBy('sort_order')
            ->with(['items' => fn($q) => $q->orderBy('name')])
            ->get();

        return view('restaurant.menu.index', compact('categories'));
    }
    public function create() { return view('restaurant.menu.create',['categories'=>MenuCategory::where('is_active',true)->orderBy('sort_order')->get()]); }
    public function store(Request $request) {
        $data = $request->validate(['menu_category_id'=>'required|exists:menu_categories,id','name'=>'required','description'=>'nullable','price'=>'required|numeric|min:0','is_available'=>'boolean']);
        MenuItem::create(array_merge($data,['is_available'=>$request->boolean('is_available',true)]));
        return redirect()->route('restaurant.menu.index')->with('success','Plat ajouté au menu.');
    }
    public function show(MenuItem $menu) { return view('restaurant.menu.show',['item'=>$menu]); }
    public function edit(MenuItem $menu) { return view('restaurant.menu.edit',['item'=>$menu,'categories'=>MenuCategory::where('is_active',true)->orderBy('sort_order')->get()]); }
    public function update(Request $request, MenuItem $menu) {
        $data = $request->validate(['menu_category_id'=>'required|exists:menu_categories,id','name'=>'required','description'=>'nullable','price'=>'required|numeric|min:0','is_available'=>'boolean']);
        $menu->update(array_merge($data,['is_available'=>$request->boolean('is_available',true)]));
        return redirect()->route('restaurant.menu.index')->with('success','Plat mis à jour.');
    }
    public function destroy(MenuItem $menu) { $menu->update(['is_available'=>false]); return redirect()->route('restaurant.menu.index')->with('success','Plat retiré du menu.'); }
}
