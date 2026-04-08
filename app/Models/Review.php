<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'user_id',
        'game_id',
        'rating_graphics',
        'rating_optimization',
        'rating_music',
        'rating_vibe',
        'rating_story',
        'rating_gameplay',
        'rating_difficulty',
        'rating_replayability',
        'rating_fun',
        'rating_overall',
        'review_text',
        'playtime_hours',
        'status',
        'completed_at'
    ];

    // Relacja: Recenzja należy do użytkownika
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relacja: Recenzja dotyczy konkretnej gry
    public function game()
    {
        return $this->belongsTo(Game::class);
    }
}
