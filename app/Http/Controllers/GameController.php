<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;
class GameController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $games = Game::when($search, function ($query, $search) {
            return $query->where('title', 'like', "%{$search}%");
        })
            ->orderBy('id', 'asc') // <--- ZMIEŃ NA 'asc' (od najstarszych/najmniejszych ID)
            ->paginate(24);

        return view('games.index', compact('games'));
    }

    public function show($id){
        $game = Game::findOrFail($id);
        return view('games.show', compact('game'));

    }




}
