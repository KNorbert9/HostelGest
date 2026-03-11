<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Administrateur',
                'email' => 'admin@hotel.com',
                'password' => Hash::make('password'),
                'phone' => '+225 07 00 00 00',
                'is_active' => true,
                'role' => 'Admin',
            ],
            [
                'name' => 'Norbert Manager',
                'email' => 'manager@hotel.com',
                'password' => Hash::make('password'),
                'phone' => '+225 07 11 11 11',
                'is_active' => true,
                'role' => 'Manager',
            ],
            [
                'name' => 'Marie Réceptionniste',
                'email' => 'reception@hotel.com',
                'password' => Hash::make('password'),
                'phone' => '+225 07 22 22 22',
                'is_active' => true,
                'role' => 'Réceptionniste',
            ],
            [
                'name' => 'Jean Staff',
                'email' => 'staff@hotel.com',
                'password' => Hash::make('password'),
                'phone' => '+225 07 33 33 33',
                'is_active' => true,
                'role' => 'Staff',
            ],
        ];

        foreach ($users as $userData) {
            $role = $userData['role'];
            unset($userData['role']);
            $user = User::firstOrCreate(['email' => $userData['email']], $userData);
            $user->assignRole($role);
        }
    }
}
