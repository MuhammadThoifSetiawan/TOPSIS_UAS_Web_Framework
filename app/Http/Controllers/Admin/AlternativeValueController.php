<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Alternative;
use App\Models\Criteria;
use App\Models\AlternativeValue;

class AlternativeValueController extends Controller {
    // show list of alternatives with link to edit values
    public function index(){
        $alternatives = Alternative::all();
        return view('admin.values.index', compact('alternatives'));
    }

    // show edit form for one alternative's values
    public function edit(Alternative $alternative){
        $criteria = Criteria::orderBy('id')->get();
        $values = AlternativeValue::where('alternative_id',$alternative->id)->get()->keyBy('criteria_id');
        return view('admin.values.edit', compact('alternative','criteria','values'));
    }

    // update values
    public function update(Request $r, Alternative $alternative){
        $data = $r->validate([
            'values' => 'required|array'
        ]);
        foreach($data['values'] as $critId => $val){
            AlternativeValue::updateOrCreate(
                ['alternative_id'=>$alternative->id,'criteria_id'=>$critId],
                ['value'=>floatval($val)]
            );
        }
        return redirect()->route('admin.values.index')->with('success','Values updated.');
    }
}
