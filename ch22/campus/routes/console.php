<?php

use App\Mail\EventReminder;
use App\Models\Event;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schedule;

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

Artisan::command('user:password {email}', function (string $email) {
    $user = User::where('email', $email)->firstOrFail();
    $password = $this->secret('New password');
    if (Validator::make(['p' => $password], ['p' => Password::min(12)])->fails()) {
        $this->error('At least 12 characters are needed.');
        return 1;
    }
    $user->update(['password' => $password]);
    $this->info("Password of $user->name stored");
    return 0;
})->purpose('Set the password of a user');

Artisan::command('events:remind', function () {
    $day = now('Asia/Kolkata')->addDay()->startOfDay();
    $events = Event::with('students')->where('starts_at', '>=', $day->copy()->utc())
        ->where('starts_at', '<', $day->copy()->addDay()->utc())->get();
    foreach ($events as $event) {
        foreach ($event->students as $student) {
            Mail::to($student)->queue(new EventReminder($event, $student));
        }
        $this->info("$event->title: {$event->students->count()} reminders");
    }
})->purpose('Send reminders for the events of tomorrow');

Schedule::command('events:remind')->dailyAt('18:00')->timezone('Asia/Kolkata');
