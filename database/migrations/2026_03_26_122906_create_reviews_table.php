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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Id użytkownika
            $table->foreignId('game_id')->constrained()->onDelete('cascade'); // id gry


            $table->unsignedTinyInteger('rating_graphics')->nullable();    // Grafika
            $table->unsignedTinyInteger('rating_optimization')->nullable(); // Optymalizacja
            $table->unsignedTinyInteger('rating_music')->nullable();        // Muzyka
            $table->unsignedTinyInteger('rating_vibe')->nullable();         // Klimat / Atmosfera
            $table->unsignedTinyInteger('rating_story')->nullable();        // Fabuła
            $table->unsignedTinyInteger('rating_gameplay')->nullable();     // Mechanika gry
            $table->unsignedTinyInteger('rating_difficulty')->nullable();   // Poziom trudności
            $table->unsignedTinyInteger('rating_replayability')->nullable();// Czy chce się grać ponownie?
            $table->unsignedTinyInteger('rating_fun')->nullable();          // CZYSTA FRAJDA (Miodność)
            $table->unsignedTinyInteger('rating_overall')->nullable();      // Główna, końcowa ocena
            $table->text('review_text')->nullable();                        // Treść recenzji (opcjonalnie)
            $table->unsignedInteger('playtime_hours')->nullable();          // Czas gry wpisany przez użytkownika
            $table->enum('status', ['backlog', 'playing', 'completed', 'dropped'])->default('backlog');
            $table->date('completed_at')->nullable();

            $table->timestamps();
            $table->unique(['user_id', 'game_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
