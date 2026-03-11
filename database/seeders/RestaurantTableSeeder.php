<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\RestaurantTable;

class RestaurantTableSeeder extends Seeder
{
    public function run(): void
    {
        $tables = [
            ['number'=>'R01','capacity'=>2,'zone'=>'restaurant','status'=>'available'],
            ['number'=>'R02','capacity'=>2,'zone'=>'restaurant','status'=>'occupied'],
            ['number'=>'R03','capacity'=>4,'zone'=>'restaurant','status'=>'available'],
            ['number'=>'R04','capacity'=>4,'zone'=>'restaurant','status'=>'reserved'],
            ['number'=>'R05','capacity'=>6,'zone'=>'restaurant','status'=>'available'],
            ['number'=>'R06','capacity'=>6,'zone'=>'restaurant','status'=>'available'],
            ['number'=>'R07','capacity'=>8,'zone'=>'restaurant','status'=>'available'],
            ['number'=>'B01','capacity'=>2,'zone'=>'bar',       'status'=>'available'],
            ['number'=>'B02','capacity'=>2,'zone'=>'bar',       'status'=>'occupied'],
            ['number'=>'B03','capacity'=>4,'zone'=>'bar',       'status'=>'available'],
            ['number'=>'T01','capacity'=>4,'zone'=>'terrasse',  'status'=>'available'],
            ['number'=>'T02','capacity'=>4,'zone'=>'terrasse',  'status'=>'available'],
            ['number'=>'T03','capacity'=>6,'zone'=>'terrasse',  'status'=>'available'],
            ['number'=>'SP1','capacity'=>12,'zone'=>'salon_prive','status'=>'available'],
        ];
        foreach ($tables as $t) {
            RestaurantTable::firstOrCreate(['number'=>$t['number']], $t);
        }
    }
}
