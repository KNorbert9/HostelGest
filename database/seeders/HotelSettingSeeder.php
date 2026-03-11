<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\HotelSetting;

class HotelSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // General
            ['key'=>'hotel_name',        'value'=>'HostelGest',            'group'=>'general',  'label'=>'Nom de l\'hôtel'],
            ['key'=>'hotel_tagline',     'value'=>'L\'excellence à votre service', 'group'=>'general', 'label'=>'Slogan'],
            ['key'=>'hotel_email',       'value'=>'contact@hostelgest.com','group'=>'general','label'=>'Email'],
            ['key'=>'hotel_phone',       'value'=>'+225 27 22 00 00',      'group'=>'general',  'label'=>'Téléphone'],
            ['key'=>'hotel_address',     'value'=>'Plateau, Abidjan, Côte d\'Ivoire','group'=>'general','label'=>'Adresse'],
            ['key'=>'hotel_city',        'value'=>'Abidjan',               'group'=>'general',  'label'=>'Ville'],
            ['key'=>'hotel_country',     'value'=>'Côte d\'Ivoire',        'group'=>'general',  'label'=>'Pays'],
            ['key'=>'hotel_stars',       'value'=>'4',                     'group'=>'general',  'label'=>'Étoiles'],
            // Finance
            ['key'=>'currency',          'value'=>'XOF',                   'group'=>'finance',  'label'=>'Devise'],
            ['key'=>'currency_symbol',   'value'=>'FCFA',                  'group'=>'finance',  'label'=>'Symbole devise'],
            ['key'=>'default_tax_rate',  'value'=>'18',                    'group'=>'finance',  'label'=>'Taux TVA (%)'],
            ['key'=>'deposit_percentage','value'=>'30',                    'group'=>'finance',  'label'=>'Acompte (%)'],
            // Operations
            ['key'=>'checkin_time',      'value'=>'14:00',                 'group'=>'operations','label'=>'Heure arrivée'],
            ['key'=>'checkout_time',     'value'=>'12:00',                 'group'=>'operations','label'=>'Heure départ'],
            ['key'=>'low_stock_notify',  'value'=>'1',                     'group'=>'operations','label'=>'Alertes stock bas'],
        ];

        foreach ($settings as $s) {
            HotelSetting::firstOrCreate(['key' => $s['key']], $s);
        }
    }
}
