<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PermissionSeeder::class,
            UserSeeder::class,
            HotelSettingSeeder::class,
            RoomTypeSeeder::class,
            RoomSeeder::class,
            DepartmentSeeder::class,
            EmployeeSeeder::class,
            ClientSeeder::class,
            MenuSeeder::class,
            RestaurantTableSeeder::class,
            StockSeeder::class,
            ReservationSeeder::class,
        ]);
    }
}
