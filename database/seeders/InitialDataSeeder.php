<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Alternative;
use App\Models\Criteria;
use App\Models\AlternativeValue;

class InitialDataSeeder extends Seeder {
    public function run(){
        // criteria
        $criteria = [
            ['name'=>'Harga','type'=>'cost'],
            ['name'=>'Ukuran Layar','type'=>'benefit'],
            ['name'=>'Kapasitas Baterai','type'=>'benefit'],
            ['name'=>'Kecepatan CPU','type'=>'benefit'],
            ['name'=>'RAM','type'=>'benefit'],
            ['name'=>'Storage','type'=>'benefit'],
        ];
        foreach($criteria as $c) Criteria::create($c);

        // alternatives locked
        $alts = ['Apple iPad','Samsung Galaxy Tab','Xiaomi Pad','Lenovo Tab','Huawei MatePad'];
        foreach($alts as $a) Alternative::create(['name'=>$a,'locked'=>true]);

        // example numeric values for each alt in same order as criteria
        $values = [
            ['Apple iPad',    [900, 10.2, 7600, 900, 4, 64]],
            ['Samsung Galaxy Tab',[600, 10.4, 8000, 850, 4, 128]],
            ['Xiaomi Pad',     [350, 11.0, 8720, 820, 6, 128]],
            ['Lenovo Tab',     [250, 10.1, 7000, 700, 4, 64]],
            ['Huawei MatePad', [450, 10.4, 7250, 780, 6, 128]],
        ];

        $criteriaList = Criteria::orderBy('id')->get();
        foreach($values as $v){
            $alt = Alternative::where('name',$v[0])->first();
            foreach($criteriaList as $idx => $c){
                AlternativeValue::create([
                    'alternative_id'=>$alt->id,
                    'criteria_id'=>$c->id,
                    'value'=>$v[1][$idx],
                ]);
            }
        }
    }
}
