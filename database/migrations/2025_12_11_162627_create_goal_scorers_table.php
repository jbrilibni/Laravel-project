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
        Schema::create('goal_scorers', function (Blueprint $table) {
    $table->bigIncrements('id');
    $table->unsignedBigInteger('match_id');
    $table->unsignedBigInteger('player_id');
    $table->integer('goals')->default(1);
    $table->timestamps();

    $table->foreign('match_id')->references('id')->on('matches')->onDelete('cascade');
    $table->foreign('player_id')->references('id')->on('players')->onDelete('cascade');
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('goal_scorers');
    }
};
