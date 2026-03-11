<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\{MenuCategory, MenuItem};

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menu = [
            ['name'=>'Entrées','icon'=>'salad','items'=>[
                ['name'=>'Salade Niçoise',        'price'=>4500, 'description'=>'Salade fraîche avec thon, olives et anchois'],
                ['name'=>'Soupe du jour',          'price'=>2500, 'description'=>'Soupe maison selon arrivage'],
                ['name'=>'Avocat crevettes',       'price'=>5500, 'description'=>'Avocat frais garni de crevettes sauce cocktail'],
                ['name'=>'Plateau de charcuterie', 'price'=>8000, 'description'=>'Assortiment de charcuteries fines'],
            ]],
            ['name'=>'Plats principaux','icon'=>'dish','items'=>[
                ['name'=>'Poulet braisé',          'price'=>8500, 'description'=>'Poulet mariné aux épices locales, braisé au charbon'],
                ['name'=>'Alloco poisson braisé',  'price'=>6000, 'description'=>'Bananes plantain frites avec poisson braisé'],
                ['name'=>'Grillades mixtes',       'price'=>15000,'description'=>'Assortiment de viandes grillées'],
                ['name'=>'Thiéboudienne',          'price'=>7000, 'description'=>'Riz au poisson à la sénégalaise'],
                ['name'=>'Attiéké poisson',        'price'=>5500, 'description'=>'Semoule de manioc avec poisson frais'],
                ['name'=>'Côte de boeuf 400g',     'price'=>22000,'description'=>'Côte de boeuf grillée, sauce au poivre'],
            ]],
            ['name'=>'Desserts','icon'=>'dessert','items'=>[
                ['name'=>'Fondant au chocolat',    'price'=>3500, 'description'=>'Gâteau fondant au chocolat noir'],
                ['name'=>'Crème brûlée',           'price'=>3000, 'description'=>'Crème brûlée à la vanille de Madagascar'],
                ['name'=>'Salade de fruits frais', 'price'=>2500, 'description'=>'Fruits frais de saison'],
                ['name'=>'Glaces (2 boules)',      'price'=>2000, 'description'=>'Au choix: vanille, chocolat, fraise'],
            ]],
            ['name'=>'Boissons','icon'=>'drink','items'=>[
                ['name'=>'Eau minérale 50cl',       'price'=>500,  'description'=>''],
                ['name'=>'Jus de fruit frais 25cl', 'price'=>1500, 'description'=>'Orange, mangue, goyave, bissap'],
                ['name'=>'Bière locale 65cl',        'price'=>2000, 'description'=>'Gazelle, Flag, Solibra'],
                ['name'=>'Coca-Cola/Fanta 33cl',    'price'=>1000, 'description'=>''],
                ['name'=>'Café express',            'price'=>1000, 'description'=>'Café Nespresso'],
                ['name'=>'Thé/Tisane',              'price'=>1000, 'description'=>'Assortiment de thés'],
            ]],
            ['name'=>'Cocktails & Vins','icon'=>'wine','items'=>[
                ['name'=>'Cocktail maison',         'price'=>4500, 'description'=>'Cocktail signature du bar'],
                ['name'=>'Mojito',                  'price'=>4000, 'description'=>'Rhum blanc, citron vert, menthe, sucre de canne'],
                ['name'=>'Vin rouge (verre)',       'price'=>3500, 'description'=>'Sélection du sommelier'],
                ['name'=>'Champagne (flûte)',       'price'=>8000, 'description'=>'Moët & Chandon'],
            ]],
        ];

        foreach ($menu as $catData) {
            $cat = MenuCategory::firstOrCreate(['name'=>$catData['name']], ['name'=>$catData['name'],'icon'=>$catData['icon'],'is_active'=>true,'sort_order'=>array_search($catData,$menu)+1]);
            foreach ($catData['items'] as $item) {
                MenuItem::firstOrCreate(['name'=>$item['name'],'menu_category_id'=>$cat->id], array_merge($item,['menu_category_id'=>$cat->id,'is_available'=>true]));
            }
        }
    }
}
