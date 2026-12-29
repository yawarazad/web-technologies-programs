<?php

namespace App\Models;

use DomainException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\DB;

class Event extends Model
{
    protected $fillable = ['title', 'category', 'venue', 'starts_at', 'capacity', 'status'];

    protected function casts(): array
    {
        return ['starts_at' => 'datetime', 'capacity' => 'integer',
                'status' => Status::class];
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'registrations')->withTimestamps();
    }

    public function indiaTime(): string
    {
        return $this->starts_at->timezone('Asia/Kolkata')->format('j F Y, g:i a');
    }

    public function seatsText(): string              // needs students_count
    {
        return match (true) {
            $this->status === Status::Closed => 'Registration closed',
            $this->capacity === null => 'No limit on seats',
            $this->capacity === 0 => 'No seats offered',
            $this->students_count >= $this->capacity => 'Full',
            default => 'Seats left: ' . ($this->capacity - $this->students_count),
        };
    }

    public function problem(): ?string               // why nobody can register
    {
        return match (true) {
            $this->starts_at->lessThanOrEqualTo(now()) => 'The event has already begun',
            $this->status === Status::Closed,
            $this->capacity !== null && $this->students_count >= $this->capacity
                => $this->seatsText(),
            default => null,
        };
    }

    public function register(User $student): void
    {
        DB::transaction(function () use ($student) {
            $event = self::lockForUpdate()->findOrFail($this->id);
            $event->loadCount('students');
            $already = $event->students()->whereKey($student->id)->exists();
            $problem = $already ? 'You are already registered' : $event->problem();
            if ($problem !== null) {
                throw new DomainException("$problem.");
            }
            $event->students()->attach($student);
        });
    }
}
