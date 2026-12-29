<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Course;
use App\Models\Department;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            'CSE' => ['Computer Science', [
                ['CS-101', 'Asha Verma', 82], ['CS-102', 'Imran Khan', 74],
                ['CS-103', 'Kavya Rao', 91], ['CS-104', 'Mohit Jain', null]]],
            'IT' => ['Information Technology', [
                ['IT-101', 'Neha Gupta', 67], ['IT-102', 'Ravi Kumar', 58],
                ['IT-103', 'Sana Mir', 88]]],
            'ECE' => ['Electronics', [
                ['EC-101', 'Arjun Singh', 39], ['EC-102', 'Divya Nair', 71]]],
        ];
        foreach ($departments as $code => [$name, $students]) {
            $department = Department::create(['code' => $code, 'name' => $name]);
            foreach ($students as [$rollNo, $student, $marks]) {
                $department->students()->create(
                    ['roll_no' => $rollNo, 'name' => $student, 'marks' => $marks]);
            }
        }
        foreach (['Databases', 'Networks', 'Web Technologies'] as $title) {
            Course::create(['title' => $title]);
        }
        Book::create(['title' => 'Programming in C', 'copies' => 2]);
        Book::create(['title' => 'Computer Networks', 'copies' => 0]);
    }
}
