<?php

namespace Database\Seeders;

use App\Models\Criteria;
use Illuminate\Database\Seeder;

class CriteriaSeeder extends Seeder
{
    public function run()
    {
        $criterias = [
            [
                'name' => 'Harga',
                'weight' => 0.40, // Bobot 40%
                'type' => 'cost'  // Semakin murah semakin bagus
            ],
            [
                'name' => 'Kualitas Layar',
                'weight' => 0.25, // Bobot 25%
                'type' => 'benefit' // Semakin tinggi nilainya semakin bagus
            ],
            [
                'name' => 'Performa CPU',
                'weight' => 0.20, // Bobot 20%
                'type' => 'benefit'
            ],
            [
                'name' => 'Kapasitas Baterai',
                'weight' => 0.15, // Bobot 15%
                'type' => 'benefit'
            ],
        ];

        foreach ($criterias as $c) {
            Criteria::create($c);
        }
    }
}
