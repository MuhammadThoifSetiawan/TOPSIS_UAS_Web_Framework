<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Alternative;

class AlternativeController extends Controller {
    public function index(){ $alts = Alternative::all(); return view('admin.alternatives.index', compact('alts')); }
    public function create(){ return view('admin.alternatives.create'); }
    public function store(Request $r){Alternative::create([
    'brand' => $r->brand,
    'model' => $r->model,
    'locked' => $r->locked ? 1 : 0,
    ]); return redirect()->route('alternatives.index'); }
    public function edit(Alternative $alternative){ return view('admin.alternatives.edit', compact('alternative')); }
    public function update(Request $r, Alternative $alternative){
    $data = $r->validate([
        'brand' => 'required|string',
        'model' => 'required|string',
        'locked' => 'nullable|boolean',
    ]);

    $alternative->update($data);

    return redirect()->route('alternatives.index');
}

    public function destroy(Alternative $alternative){
        if($alternative->locked) return back()->with('error','Alternatif ini dikunci dan tidak dapat dihapus.');
        $alternative->delete();
        return redirect()->route('alternatives.index');
    }
}
