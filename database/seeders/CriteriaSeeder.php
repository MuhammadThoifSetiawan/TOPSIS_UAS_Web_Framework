<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Criteria;

class CriteriaSeeder extends Seeder
{
    public function run(): void
    {

        $data = [
            ['name' => 'Harga', 'type' => 'cost'],     // ID = 1
            ['name' => 'Ukuran Layar', 'type' => 'benefit'], // ID = 2
            ['name' => 'Kapasitas Baterai', 'type' => 'benefit'], // ID = 3
            ['name' => 'Kecepatan CPU', 'type' => 'benefit'], // ID = 4
            ['name' => 'RAM', 'type' => 'benefit'], // ID = 5
            ['name' => 'Storage', 'type' => 'benefit'], // ID = 6
        ];

        foreach ($data as $c) {
            Criteria::create($c);
        }
    }
}
