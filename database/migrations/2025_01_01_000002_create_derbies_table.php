<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(){
        Schema::create('derbies', function(Blueprint $table){
            $table->id();
            $table->foreignId('owner_id')->constrained('owners')->onDelete('cascade');
            $table->decimal('weight', 6, 2);
            $table->string('tag')->nullable();
            $table->timestamps();
        });
    }
    public function down(){
        Schema::dropIfExists('derbies');
    }
};
