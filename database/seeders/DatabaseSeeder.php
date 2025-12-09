<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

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
        $this->call([UserSeeder::class,CategorySeeder::class]);//the role of the hole file {DatabaseSeeder}
        $this->call([BookSeeder::class , AuthorSeeder::class]);
        //is to call other seeders
        // $this->call(UserSeeder::class);
    }
}
