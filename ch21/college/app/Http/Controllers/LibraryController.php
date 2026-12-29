<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Student;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LibraryController extends Controller
{
    public function index(): View
    {
        return view('library',
            ['books' => Book::with('students')->orderBy('title')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'book' => 'required|integer|exists:books,id',
            'roll_no' => 'required|string|exists:students,roll_no',
        ]);
        $student = Student::where('roll_no', $data['roll_no'])->firstOrFail();
        try {
            Book::findOrFail($data['book'])->issueTo($student);
        } catch (DomainException $error) {
            return back()->withInput()->withErrors(['book' => $error->getMessage()]);
        }
        return to_route('library')->with('message', 'The book is issued.');
    }

    public function destroy(Book $book, Student $student): RedirectResponse
    {
        $book->takeBackFrom($student);
        return to_route('library')->with('message', 'The book is returned.');
    }
}
