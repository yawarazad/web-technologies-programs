<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([['CS-101', 'Asha Verma', 'asha'], ['CS-102', 'Imran Khan', 'imran'],
                  ['IT-101', 'Neha Gupta', 'neha'], ['IT-102', 'Ravi Kumar', 'ravi'],
                  [null, 'Event Office', 'organiser']] as [$rollNo, $name, $mail]) {
            User::create(['roll_no' => $rollNo, 'name' => $name,
                'email' => "$mail@example.edu", 'password' => Str::random(40),
                'role' => $rollNo === null ? 'organiser' : 'student']);
        }
        foreach (require database_path('events.php') as $row) {
            $event = Event::create(Arr::except($row, 'students'));
            $event->students()->attach(User::whereIn('roll_no', $row['students'])->get());
        }
    }
}
