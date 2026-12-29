<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // passwords only for the own computer
        User::create(['name' => 'Asha Verma', 'email' => 'asha@example.edu',
            'password' => 'river-42-lamp-post', 'role' => 'student']);
        User::create(['name' => 'Meera Joshi', 'email' => 'meera@example.edu',
            'password' => 'stone-17-boat-house', 'role' => 'teacher']);

        foreach ([['Learning PHP', 'R. Mehta', 2024], ['Networks', 'S. Iyer', 2021],
                  ['Web Design', 'A. Khan', 2025]] as [$title, $author, $year]) {
            Book::create(['title' => $title, 'author' => $author, 'year' => $year]);
        }
    }
}
