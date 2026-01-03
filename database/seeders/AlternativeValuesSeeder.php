<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AlternativeValue;

class AlternativeValuesSeeder extends Seeder
{
    public function run(): void
    {
     

        $values = [
            // alt_id, criteria_id, value
            [1, 1, 9000000], [1, 2, 11.6], [1, 3, 9510], [1, 4, 3.1], [1, 5, 12], [1, 6, 256],
            [2, 1, 5300000], [2, 2, 12.1], [2, 3, 8300], [2, 4, 2.2], [2, 5, 8],  [2, 6, 256],
            [3, 1, 4600000], [3, 2, 12.1], [3, 3, 10000],[3, 4, 2.2], [3, 5, 8],  [3, 6, 256],
            [4, 1, 6000000], [4, 2, 12.7], [4, 3, 10200],[4, 4, 2.2], [4, 5, 8],  [4, 6, 256],
            [5, 1, 7000000], [5, 2, 10.9], [5, 3, 8000], [5, 4, 2.4], [5, 5, 6],  [5, 6, 128],
        ];

        foreach ($values as $v) {
            AlternativeValue::create([
                'alternative_id' => $v[0],
                'criteria_id' => $v[1],
                'value' => $v[2]
            ]);
        }
    }
}
