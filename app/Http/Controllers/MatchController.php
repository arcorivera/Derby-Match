<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\MatchModel;
use App\Models\Derby;

class MatchController extends Controller {
    public function create(Request $r){
        $derby1 = Derby::with('owner')->findOrFail($r->query('derby1_id'));
        $others = Derby::where('weight',$derby1->weight)->where('id','!=',$derby1->id)->with('owner')->get();
        return view('matches.create', compact('derby1','others'));
    }

    public function store(Request $r){
        $r->validate([
            'derby1_id'=>'required|exists:derbies,id',
            'derby2_id'=>'required|exists:derbies,id|different:derby1_id',
            'match_date'=>'required|date',
            'match_time'=>'required',
            'bet_amount'=>'nullable|numeric|min:0'
        ]);

        $m = MatchModel::create($r->only(['derby1_id','derby2_id','match_date','match_time','bet_amount']));
        return redirect()->route('matches.show',$m->id)->with('success','Match created');
    }

    public function show($id){
        $match = MatchModel::with(['derby1.owner','derby2.owner'])->findOrFail($id);
        return view('matches.show', compact('match'));
    }
}
