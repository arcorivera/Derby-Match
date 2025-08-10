<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Derby extends Model {
    use HasFactory;
    protected $fillable = ['owner_id','weight','tag'];
    public function owner(){ return $this->belongsTo(Owner::class); }
}
