<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Book ; 

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        User::truncate() ; 
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        Book::truncate() ; 
        Book::factory()->count(1000)->create() ; 
    }
}
