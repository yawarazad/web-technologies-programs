<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Student extends Model
{
    use HasFactory;

    protected $fillable = ['roll_no', 'name', 'department_id', 'marks'];

    protected function casts(): array
    {
        return ['marks' => 'integer'];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class);
    }

    public function books(): BelongsToMany
    {
        return $this->belongsToMany(Book::class)->withPivot('issued_on');
    }

    public function result(): string
    {
        return match (true) {
            $this->marks === null => 'Absent',
            $this->marks >= 40 => 'Pass',
            default => 'Fail',
        };
    }
}
