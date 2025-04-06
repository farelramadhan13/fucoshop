<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\User;
use App\Models\Package;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        User::create([
            'name' => 'Farel',
            'email' => 'farel@a',
            'password' => Hash::make('123'),
        ]);

        Game::create([
            'name' => 'Mobile Legends',
            'developer' => 'Montoon',
            'description' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptate et quae ducimus laudantium maiores illo, repellendus, distinctio asperiores tenetur quo soluta officia magni minima doloribus assumenda provident eligendi! Obcaecati, veniam?',
            'icon' => 'icons/mlbb-logo.jpeg'
        ]);

        Package::create([
            'game_id' => '1',
            'name' => '5 Diamonds + 0 Bonus',
            'amount' => '5',
            'price' => '1500',
            'image' => 'packages/diamond.png'
        ]);
    }
}
