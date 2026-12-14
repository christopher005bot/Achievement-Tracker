<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    
public function up(): void
{
    Schema::create('achievements', function (Blueprint $table) {
        $table->id();

        // Links each achievement to its owner.
        $table->foreignId('user_id')
              ->constrained()
              ->cascadeOnDelete();

        $table->string('title', 150);
        $table->text('description')->nullable();
        $table->string('category', 100);
        $table->date('achieved_at')->nullable();

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('achievements');
    }
};
