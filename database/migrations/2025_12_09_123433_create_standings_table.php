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
        Schema::create('standings', function (Blueprint $table) {
    $table->bigIncrements('id');

    $table->unsignedBigInteger('team_id');
    $table->integer('played')->default(0);
    $table->integer('win')->default(0);
    $table->integer('draw')->default(0);
    $table->integer('lose')->default(0);

    // TAMBAHKAN KOLOM INI
    $table->integer('goals_for')->default(0);
    $table->integer('goals_against')->default(0);
    $table->integer('goal_difference')->default(0);

    $table->integer('points')->default(0);

    $table->timestamps();

    $table->foreign('team_id')->references('id')->on('teams')->onDelete('cascade');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('standings');
    }
};
