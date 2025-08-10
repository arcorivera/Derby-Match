<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Owner;
use App\Models\Derby;

class DerbyController extends Controller {

    public function home(){
        return view('home');
    }

    public function store(Request $r){
        $r->validate([
            'owner_name' => 'required|string|max:255',
            'weight' => 'required|numeric|min:0'
        ]);

        $owner = Owner::firstOrCreate(['name' => $r->owner_name]);

        $derby = Derby::create([
            'owner_id' => $owner->id,
            'weight' => $r->weight,
            'tag' => $r->tag ?? null,
        ]);

        return response()->json([
            'status'=>'success',
            'message'=>'Successfully registered',
            'derby' => $derby->load('owner')
        ]);
    }

    public function index(Request $r){
        $query = Derby::with('owner');
        if($r->has('min_weight')) $query->where('weight','>=',$r->min_weight);
        if($r->has('max_weight')) $query->where('weight','<=',$r->max_weight);
        $derbies = $query->orderBy('created_at','desc')->get();
        return view('derbies.index', compact('derbies'));
    }

    public function show($id){
        $derby = Derby::with('owner')->findOrFail($id);
        return view('derbies.show', compact('derby'));
    }

    public function storeForOwner(Request $r, $ownerId){
        $r->validate(['weight'=>'required|numeric|min:0']);
        $owner = Owner::findOrFail($ownerId);
        $derby = Derby::create(['owner_id'=>$owner->id,'weight'=>$r->weight,'tag'=>$r->tag ?? null]);
        return redirect()->back()->with('success','Derby added');
    }

    public function sameWeight(Request $r, $derbyId){
        $derby = Derby::findOrFail($derbyId);
        $same = Derby::where('weight',$derby->weight)
            ->where('id','!=',$derby->id)
            ->with('owner')
            ->get();
        return response()->json($same);
    }
}
