<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\{StockCategory, StockItem, Supplier};

class StockSeeder extends Seeder
{
    public function run(): void
    {
        // Suppliers
        $suppliers = [
            Supplier::firstOrCreate(['name'=>'CFCI Distribution'],['name'=>'CFCI Distribution','contact_person'=>'Koné Ali','phone'=>'+225 27 21 11 22','is_active'=>true]),
            Supplier::firstOrCreate(['name'=>'Abidjan Boissons'],  ['name'=>'Abidjan Boissons',  'contact_person'=>'Traoré Paul','phone'=>'+225 27 21 33 44','is_active'=>true]),
        ];

        $categories = [
            ['name'=>'Boissons','items'=>[
                ['name'=>'Eau minérale 50cl',  'unit'=>'carton','current_stock'=>25,'minimum_stock'=>10,'unit_price'=>3500, 'supplier_idx'=>1],
                ['name'=>'Bière Gazelle 65cl', 'unit'=>'carton','current_stock'=>8, 'minimum_stock'=>10,'unit_price'=>12000,'supplier_idx'=>1],
                ['name'=>'Coca-Cola 33cl',     'unit'=>'carton','current_stock'=>15,'minimum_stock'=>5, 'unit_price'=>8000, 'supplier_idx'=>1],
                ['name'=>'Jus de fruits 1L',   'unit'=>'boîte', 'current_stock'=>20,'minimum_stock'=>8, 'unit_price'=>1500, 'supplier_idx'=>1],
            ]],
            ['name'=>'Alimentation','items'=>[
                ['name'=>'Riz 25kg',           'unit'=>'sac',   'current_stock'=>12,'minimum_stock'=>5, 'unit_price'=>18000,'supplier_idx'=>0],
                ['name'=>'Huile végétale 5L',  'unit'=>'bidon', 'current_stock'=>8, 'minimum_stock'=>3, 'unit_price'=>6000, 'supplier_idx'=>0],
                ['name'=>'Farine 50kg',        'unit'=>'sac',   'current_stock'=>4, 'minimum_stock'=>2, 'unit_price'=>22000,'supplier_idx'=>0],
                ['name'=>'Sucre 1kg',          'unit'=>'kg',    'current_stock'=>30,'minimum_stock'=>10,'unit_price'=>800,  'supplier_idx'=>0],
            ]],
            ['name'=>'Hygiène/Linge','items'=>[
                ['name'=>'Draps king-size',    'unit'=>'pièce', 'current_stock'=>50,'minimum_stock'=>20,'unit_price'=>5000, 'supplier_idx'=>0],
                ['name'=>'Serviettes bain',    'unit'=>'pièce', 'current_stock'=>80,'minimum_stock'=>30,'unit_price'=>2500, 'supplier_idx'=>0],
                ['name'=>'Savon 100g',         'unit'=>'boîte', 'current_stock'=>5, 'minimum_stock'=>5, 'unit_price'=>3000, 'supplier_idx'=>0],
                ['name'=>'Shampoing 50ml',     'unit'=>'boîte', 'current_stock'=>3, 'minimum_stock'=>5, 'unit_price'=>4500, 'supplier_idx'=>0],
            ]],
            ['name'=>'Entretien','items'=>[
                ['name'=>'Détergent 5L',       'unit'=>'bidon', 'current_stock'=>6, 'minimum_stock'=>3, 'unit_price'=>4000, 'supplier_idx'=>0],
                ['name'=>'Désinfectant 1L',    'unit'=>'flacon','current_stock'=>12,'minimum_stock'=>5, 'unit_price'=>2000, 'supplier_idx'=>0],
                ['name'=>'Papier hygiénique',  'unit'=>'pack',  'current_stock'=>20,'minimum_stock'=>8, 'unit_price'=>5000, 'supplier_idx'=>0],
            ]],
        ];

        foreach ($categories as $catData) {
            $cat = StockCategory::firstOrCreate(['name'=>$catData['name']]);
            foreach ($catData['items'] as $item) {
                $sup = $suppliers[$item['supplier_idx']] ?? null;
                unset($item['supplier_idx']);
                StockItem::firstOrCreate(
                    ['name'=>$item['name'],'stock_category_id'=>$cat->id],
                    array_merge($item, ['stock_category_id'=>$cat->id,'supplier_id'=>$sup?->id,'is_active'=>true])
                );
            }
        }
    }
}
