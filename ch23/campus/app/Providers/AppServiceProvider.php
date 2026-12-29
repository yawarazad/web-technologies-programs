<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Auth\Events\Failed;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::define('manage-events', fn (User $user) => $user->role === 'organiser');
        Gate::define('register', fn (User $user) => $user->role === 'student');
        Gate::define('see-registrations',
            fn (User $user, User $student) => $user->is($student));

        Event::listen(function (Failed $event) {
            Log::warning('Login failed',
                ['user' => $event->user?->id, 'ip' => request()->ip()]);
        });
    }
}
