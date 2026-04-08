<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $fillable = [
        'steam_appid',
        'title',
        'description',
        'header_image',
        'poster_path',
        'steam_recommendations'
    ];
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
