<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title', 100);
            $table->unsignedInteger('copies');
            $table->timestamps();
        });

        Schema::create('book_student', function (Blueprint $table) {
            $table->foreignId('book_id')->constrained();
            $table->foreignId('student_id')->constrained();
            $table->date('issued_on');
            $table->primary(['book_id', 'student_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_student');
        Schema::dropIfExists('books');
    }
};
