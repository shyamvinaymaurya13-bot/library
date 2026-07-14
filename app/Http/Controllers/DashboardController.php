<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Student;
use App\Models\BookLoan;
use App\Models\Subscription;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks = Book::count();
        $totalStudents = Student::count();
        $totalLoans = BookLoan::count();
        $totalRevenue = Subscription::sum('amount');

        $newStudents = Student::orderBy('id', 'desc')->take(5)->get();
        $recentLoans = BookLoan::with(['book', 'student'])->orderBy('id', 'desc')->take(5)->get();
        $recentSubscriptions = Subscription::with('student')->orderBy('id', 'desc')->take(5)->get();

        return view('dashboard', compact(
            'totalBooks',
            'totalStudents',
            'totalLoans',
            'totalRevenue',
            'newStudents',
            'recentLoans',
            'recentSubscriptions'
        ));
    }
}
