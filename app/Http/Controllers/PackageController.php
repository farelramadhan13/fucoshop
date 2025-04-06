<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PackageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $games = Game::all();
        return view('packages.index', ['games' => $games]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Game $game)
    {
        return view('packages.create', ['game' => $game]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'game_id' => 'required',
            'name' => 'required',
            'amount' => ['required', 'integer'],
            'price' => ['required', 'integer'],
            'image' => ['required', 'file', 'image', 'mimes:png,jpg,jpeg', 'max:2048']
        ]);

        $image = $request->file('image');
        $imageName = $image->hashName();
        $image->storeAs('game/packages/', $imageName, 'public');
        $validated['image'] = 'packages/'. $imageName;

        Package::create($validated);
        return to_route('packages.show', $validated['game_id']);
    }

    /**
     * Display the specified resource.
     */
    public function show(Game $game)
    {
        $packages = Package::where('game_id',$game->id)->get();
        return view('packages.show', [
            'game' => $game,
            'packages' => $packages,
            'package' => Package::where('id', (request()->package ?? ($packages->first()->id ?? new Package())) )->first()
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Package $package)
    {
        return view('packages.edit', [
            'package' => $package,
            'game' => Game::where('id', $package->game_id)->first()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Package $package)
    {
        $validated = $request->validate([
            'game_id' => 'required',
            'name' => 'required',
            'amount' => ['required', 'integer'],
            'price' => ['required', 'integer'],
            'image' => ['nullable', 'file', 'image', 'mimes:png,jpg,jpeg', 'max:2048']
        ]);

        if($request->hasFile('image')) {
            Storage::disk('public')->delete('storage/game/', $package->image);

            $image = $request->file('image');
            $imageName = $image->hashName();
            $image->storeAs('game/packages/', $imageName, 'public');
            $validated['image'] = 'packages/'. $imageName;
        }

        $package->update($validated);
        return to_route('packages.show', $package->game_id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Package $package)
    {
        Storage::disk('public')->delete('storage/game/', $package->image);
        $package->delete();
        return to_route('packages.show', $package->game_id);
    }
}
