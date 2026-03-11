<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Client;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $clients = [
            ['first_name'=>'Ibrahim',  'last_name'=>'Diallo',   'email'=>'ibrahim.diallo@email.com',  'phone'=>'+225 07 10 20 30','nationality'=>'Guinéen',    'status'=>'active'],
            ['first_name'=>'Sophie',   'last_name'=>'Martin',   'email'=>'sophie.martin@gmail.com',   'phone'=>'+33 6 12 34 56 78','nationality'=>'Française',  'status'=>'vip'],
            ['first_name'=>'Moussa',   'last_name'=>'Konaté',   'email'=>'moussa.konate@email.com',   'phone'=>'+225 05 44 55 66','nationality'=>'Ivoirien',   'status'=>'active'],
            ['first_name'=>'Isabelle', 'last_name'=>'Dupont',   'email'=>'i.dupont@corporate.com',    'phone'=>'+32 495 12 34 56','nationality'=>'Belge',      'status'=>'vip','type'=>'corporate','company_name'=>'Brussels Corp'],
            ['first_name'=>'Kofi',     'last_name'=>'Mensah',   'email'=>'kofi.mensah@email.com',     'phone'=>'+233 24 123 4567','nationality'=>'Ghanéen',    'status'=>'active'],
            ['first_name'=>'Aminata',  'last_name'=>'Camara',   'email'=>'aminata.camara@email.com',  'phone'=>'+221 77 111 22 33','nationality'=>'Sénégalaise','status'=>'active'],
            ['first_name'=>'Paul',     'last_name'=>'Ndong',    'email'=>'paul.ndong@business.com',   'phone'=>'+241 06 12 34 56','nationality'=>'Gabonais',   'status'=>'active'],
            ['first_name'=>'Christine','last_name'=>'Müller',   'email'=>'c.muller@email.de',         'phone'=>'+49 151 12345678','nationality'=>'Allemande',  'status'=>'active'],
        ];

        foreach ($clients as $client) {
            Client::firstOrCreate(['email'=>$client['email']], $client);
        }
    }
}
