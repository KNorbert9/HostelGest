<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\RoomType;
use App\Models\SeasonalRate;
use Illuminate\Support\Str;

class RoomTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            [
                'name' => 'Chambre Standard',
                'slug' => 'standard',
                'description' => 'Chambre confortable avec tout le nécessaire pour un séjour agréable.',
                'capacity' => 2,
                'base_price' => 35000,
                'amenities' => ['WiFi','Climatisation','TV','Salle de bain privée','Bureau'],
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Chambre Supérieure',
                'slug' => 'superieure',
                'description' => 'Chambre spacieuse avec vue agréable et équipements premium.',
                'capacity' => 2,
                'base_price' => 55000,
                'amenities' => ['WiFi','Climatisation','TV LED','Minibar','Coffre-fort','Baignoire','Vue jardin'],
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Suite Junior',
                'slug' => 'suite-junior',
                'description' => 'Suite avec salon séparé, idéale pour les séjours prolongés.',
                'capacity' => 3,
                'base_price' => 85000,
                'amenities' => ['WiFi','Climatisation','TV LED','Salon séparé','Minibar','Coffre-fort','Baignoire Jacuzzi','Vue piscine'],
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Suite Présidentielle',
                'slug' => 'suite-presidentielle',
                'description' => 'Notre suite la plus luxueuse avec services personnalisés.',
                'capacity' => 4,
                'base_price' => 150000,
                'amenities' => ['WiFi Premium','Climatisation','TV 4K','Salon complet','Salle à manger','Cuisine équipée','Jacuzzi','Terrasse privée','Butler dédié'],
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Chambre Familiale',
                'slug' => 'familiale',
                'description' => 'Grande chambre avec lits supplémentaires pour familles.',
                'capacity' => 4,
                'base_price' => 70000,
                'amenities' => ['WiFi','Climatisation','TV','2 Lits doubles','Baignoire','Réfrigérateur'],
                'is_active' => true,
                'sort_order' => 5,
            ],
        ];

        foreach ($types as $typeData) {
            $type = RoomType::firstOrCreate(['slug' => $typeData['slug']], $typeData);

            // Add seasonal rate for high season (December - January)
            SeasonalRate::firstOrCreate(
                ['room_type_id' => $type->id, 'name' => 'Haute saison'],
                [
                    'room_type_id' => $type->id,
                    'name' => 'Haute saison (Fêtes)',
                    'start_date' => '2024-12-15',
                    'end_date' => '2025-01-15',
                    'price' => $typeData['base_price'] * 1.3,
                    'priority' => 1,
                    'is_active' => true,
                ]
            );
        }
    }
}
