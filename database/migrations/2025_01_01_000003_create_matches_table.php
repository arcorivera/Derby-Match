<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(){
        Schema::create('matches', function(Blueprint $table){
            $table->id();
            $table->foreignId('derby1_id')->constrained('derbies')->onDelete('cascade');
            $table->foreignId('derby2_id')->constrained('derbies')->onDelete('cascade');
            $table->date('match_date');
            $table->time('match_time');
            $table->decimal('bet_amount', 12, 2)->default(0);
            $table->timestamps();
        });
    }
    public function down(){
        Schema::dropIfExists('matches');
    }
};
