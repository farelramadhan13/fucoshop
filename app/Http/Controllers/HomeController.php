<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index() {
        $games = Cache::remember('games_list', now()->addHour(), function () {
            return Game::all();
        });
        return view('home.index', ['games' => $games]);
    }

    public function show(Game $game) {
        $packages = Cache::remember("game_packages_{$game->id}", now()->addHour(), function () use ($game) {
            return Package::where('game_id', $game->id)->get();
        });

        return view('home.show', [
            'game' => $game,
            'packages' => $packages
        ]);
    } 
}
