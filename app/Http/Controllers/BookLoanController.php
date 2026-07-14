<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Student;
use App\Models\BookLoan;
use Illuminate\Http\Request;

class BookLoanController extends Controller
{
    public function index()
    {
        $loans = BookLoan::with(['book', 'student'])->get();
        return view('book-loan-manage', compact('loans'));
    }

    public function create()
    {
        $books = Book::all();
        $students = Student::all();
        return view('book-loan-add', compact('books', 'students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'student_id' => 'required|exists:students,id',
            'loan_date' => 'required|date',
            'return_date' => 'required|date|after_or_equal:loan_date',
            'status' => 'required|in:Active,Returned',
        ]);

        BookLoan::create($request->all());

        return redirect()->route('loans.index')->with('success', 'Book loan recorded successfully!');
    }

    public function edit(BookLoan $loan)
    {
        $books = Book::all();
        $students = Student::all();
        return view('book-loan-edit', compact('loan', 'books', 'students'));
    }

    public function update(Request $request, BookLoan $loan)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'student_id' => 'required|exists:students,id',
            'loan_date' => 'required|date',
            'return_date' => 'required|date|after_or_equal:loan_date',
            'status' => 'required|in:Active,Returned',
        ]);

        $loan->update($request->all());

        return redirect()->route('loans.index')->with('success', 'Book loan updated successfully!');
    }

    public function destroy(BookLoan $loan)
    {
        $loan->delete();
        return redirect()->route('loans.index')->with('success', 'Book loan deleted successfully!');
    }
}
