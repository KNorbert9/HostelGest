<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Department;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            ['name'=>'Réception',   'description'=>'Accueil et gestion des clients'],
            ['name'=>'Hébergement', 'description'=>'Gestion des chambres et ménage'],
            ['name'=>'Restauration','description'=>'Restaurant et bar'],
            ['name'=>'Cuisine',     'description'=>'Préparation culinaire'],
            ['name'=>'Maintenance', 'description'=>'Entretien et réparations'],
            ['name'=>'Direction',   'description'=>'Direction générale'],
            ['name'=>'Sécurité',    'description'=>'Surveillance et sécurité'],
            ['name'=>'Comptabilité','description'=>'Finances et facturation'],
        ];
        foreach ($departments as $d) {
            Department::firstOrCreate(['name'=>$d['name']], $d);
        }
    }
}
