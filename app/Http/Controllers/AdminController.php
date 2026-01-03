<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Alternative;
use App\Models\Criteria;
use App\Models\AlternativeValue;
use App\Models\UserInput;

class AdminController extends Controller {
    public function dashboard(){
        $alts = Alternative::count();
        $criteria = Criteria::count();
        $submissions = UserInput::count();
        return view('admin.dashboard', compact('alts','criteria','submissions'));
    }

    public function showTopsisProcess($userInputId){
        $data = session()->get("topsis.{$userInputId}");
        if(!$data) abort(404, 'No process data found. Try re-processing the submission as the user.');
        $userInput = UserInput::findOrFail($userInputId);
        $criteria = Criteria::orderBy('id')->get();
        $alternatives = Alternative::orderBy('id')->get();
        return view('admin.topsis.process', compact('data','criteria','alternatives','userInput'));
    }

    public function submissions()
{
    $submissions = UserInput::orderBy('id', 'desc')->get();
    return view('admin.submissions.index', compact('submissions'));
}
    
}
