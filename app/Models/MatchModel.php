<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MatchModel extends Model {
    use HasFactory;
    protected $table = 'matches';
    protected $fillable = ['derby1_id','derby2_id','match_date','match_time','bet_amount'];

    public function derby1(){ return $this->belongsTo(Derby::class,'derby1_id'); }
    public function derby2(){ return $this->belongsTo(Derby::class,'derby2_id'); }
}
