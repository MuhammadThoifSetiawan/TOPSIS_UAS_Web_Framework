<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Alternative;

class AlternativesSeeder extends Seeder
{
    public function run(): void
    {
       
        $data = [
            ['brand' => 'OnePlus', 'model' => 'Pad 2'],
            ['brand' => 'Honor',   'model' => 'Pad 9'],
            ['brand' => 'Redmi',   'model' => 'Pad Pro'],
            ['brand' => 'Lenovo',  'model' => 'Tab P12'],
            ['brand' => 'Samsung', 'model' => 'Galaxy Tab S10 FE'],
        ];

        foreach ($data as $item) {
            Alternative::create($item);
        }
    }
}
