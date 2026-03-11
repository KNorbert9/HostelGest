<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\{Room, RoomType};

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $standard    = RoomType::where('slug','standard')->first();
        $superieure  = RoomType::where('slug','superieure')->first();
        $suiteJunior = RoomType::where('slug','suite-junior')->first();
        $suitePresid = RoomType::where('slug','suite-presidentielle')->first();
        $familiale   = RoomType::where('slug','familiale')->first();

        $rooms = [
            // Floor 1 - Standard
            ['number'=>'101','floor'=>1,'room_type_id'=>$standard?->id,   'status'=>'available'],
            ['number'=>'102','floor'=>1,'room_type_id'=>$standard?->id,   'status'=>'occupied'],
            ['number'=>'103','floor'=>1,'room_type_id'=>$standard?->id,   'status'=>'available'],
            ['number'=>'104','floor'=>1,'room_type_id'=>$standard?->id,   'status'=>'cleaning'],
            ['number'=>'105','floor'=>1,'room_type_id'=>$familiale?->id,  'status'=>'available'],
            // Floor 2 - Superieure
            ['number'=>'201','floor'=>2,'room_type_id'=>$superieure?->id, 'status'=>'available'],
            ['number'=>'202','floor'=>2,'room_type_id'=>$superieure?->id, 'status'=>'occupied'],
            ['number'=>'203','floor'=>2,'room_type_id'=>$superieure?->id, 'status'=>'reserved'],
            ['number'=>'204','floor'=>2,'room_type_id'=>$superieure?->id, 'status'=>'available'],
            ['number'=>'205','floor'=>2,'room_type_id'=>$familiale?->id,  'status'=>'maintenance'],
            // Floor 3 - Suites Junior
            ['number'=>'301','floor'=>3,'room_type_id'=>$suiteJunior?->id,'status'=>'available'],
            ['number'=>'302','floor'=>3,'room_type_id'=>$suiteJunior?->id,'status'=>'occupied'],
            ['number'=>'303','floor'=>3,'room_type_id'=>$suiteJunior?->id,'status'=>'available'],
            // Floor 4 - Suites Presidentielles
            ['number'=>'401','floor'=>4,'room_type_id'=>$suitePresid?->id,'status'=>'available'],
            ['number'=>'402','floor'=>4,'room_type_id'=>$suitePresid?->id,'status'=>'occupied'],
        ];

        foreach ($rooms as $room) {
            if ($room['room_type_id']) {
                Room::firstOrCreate(['number' => $room['number']], array_merge($room, ['is_active' => true]));
            }
        }
    }
}
