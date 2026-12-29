<?php

namespace App\Models;

use DomainException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\DB;

class Book extends Model
{
    protected $fillable = ['title', 'copies'];

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class)->withPivot('issued_on');
    }

    public function issueTo(Student $student): void
    {
        DB::transaction(function () use ($student) {
            $book = self::lockForUpdate()->findOrFail($this->id);
            if ($book->copies === 0) {
                throw new DomainException('No copy is available.');
            }
            if ($book->students()->whereKey($student->id)->exists()) {
                throw new DomainException('The student already has this book.');
            }
            $book->students()->attach($student, ['issued_on' => today()]);
            $book->decrement('copies');
        });
    }

    public function takeBackFrom(Student $student): void
    {
        DB::transaction(function () use ($student) {
            $book = self::lockForUpdate()->findOrFail($this->id);
            if ($book->students()->detach($student) === 1) {
                $book->increment('copies');
            }
        });
    }
}
