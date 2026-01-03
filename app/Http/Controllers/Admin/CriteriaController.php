<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Criteria;

class CriteriaController extends Controller {
    public function index(){ $criteria = Criteria::all(); return view('admin.criteria.index', compact('criteria')); }
    public function create(){ return view('admin.criteria.create'); }
    public function store(Request $r){ Criteria::create($r->validate(['name'=>'required','type'=>'required|in:cost,benefit'])); return redirect()->route('criteria.index'); }
    public function editWeight()
{
    $criteria = Criteria::all();
    return view('admin.criteria.weight', compact('criteria'));
}

public function updateWeight(Request $r)
{
    $r->validate([
        'weight' => 'required|array',
        'weight.*' => 'required|integer|min:0'
    ]);

    $total = array_sum($r->weight);
    if ($total != 100) {
        return back()->with('error', 'Total bobot harus 100');
    }

    foreach ($r->weight as $id => $w) {
        Criteria::where('id', $id)->update(['weight' => $w]);
    }

    return back()->with('success', 'Bobot berhasil diperbarui');
}
    public function destroy(Criteria $criterion){ $criterion->delete(); return redirect()->route('criteria.index'); }
}
