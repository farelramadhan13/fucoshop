<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GameController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $games = Game::paginate(10);
        return view('games.index', [
            'games' => $games
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Game $game)
    {
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('games.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'developer' => 'required',
            'name' => 'required',
            'description' => 'required',
            'icon' => ['required', 'file', 'image', 'max:2048', 'mimes:png,jpg,jpeg'],
            'banner' => ['nullable', 'file', 'image', 'max:2048', 'mimes:png,jpg,jpeg'],
        ]);

        $icon = $request->file('icon');
        $iconName = $icon->hashName();
        $icon->storeAs('game/icons/', $iconName, 'public');
        $validated['icon'] = 'icons/'.$iconName;

        if($request->hasFile('banner')) {
            $banner = $request->file('banner');
            $bannerName = $banner->hashName();
            $banner->storeAs('game/banners/', $bannerName, 'public');
            $validated['banner'] = 'banners/'. $bannerName;
        }

        Game::create($validated);
        return to_route('games.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Game $game)
    {
        return view('games.edit', ['game' => $game]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Game $game)
    {
        $validated = $request->validate([
            'developer' => 'required',
            'name' => 'required',
            'description' => 'required',
            'icon' => ['nullable', 'file', 'image', 'max:2048', 'mimes:png,jpg,jpeg'],
            'banner' => ['nullable', 'file', 'image', 'max:2048', 'mimes:png,jpg,jpeg'],
        ]);

        if($request->hasFile('icon')) {
            Storage::disk('public')->delete('game/'.$game->icon);

            $icon = $request->file('icon');
            $iconName = $icon->hashName();
            $icon->storeAs('game/icons/', $iconName, 'public');
            $validated['icon'] = 'icons/'.$iconName;
        }

        if($request->hasFile('banner')) {
            Storage::disk('public')->delete('game/'.$game->banner);

            $banner = $request->file('banner');
            $bannerName = $banner->hashName();
            $banner->storeAs('game/banners/', $bannerName, 'public');
            $validated['banner'] = 'banners/'. $bannerName;
        }

        $game->update($validated);
        return to_route('games.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Game $game)
    {
        Storage::disk('public')->delete('game/'.$game->icon);
        if($game->banner)
            Storage::disk('public')->delete('game/'.$game->banner);
        $game->delete();

        return to_route('games.index');
    }
}
