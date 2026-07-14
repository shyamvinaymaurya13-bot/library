<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Book;
use App\Models\Student;
use App\Models\BookLoan;
use App\Models\Subscription;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin user
        User::updateOrCreate(
            ['email' => 'admin@star.com'],
            [
                'name' => 'Admin Star',
                'password' => bcrypt('admin123'),
            ]
        );

        // Books
        $book1 = Book::create(['name' => 'PHP Programming', 'isbn' => '978-3-16-148410-0', 'publisher' => 'O\'Reilly', 'author' => 'Rasmus Lerdorf', 'category' => 'PHP']);
        $book2 = Book::create(['name' => 'Python Basics', 'isbn' => '978-0-13-407643-0', 'publisher' => 'Pearson', 'author' => 'Guido van Rossum', 'category' => 'Python']);
        $book3 = Book::create(['name' => 'Java Complete Reference', 'isbn' => '978-0-07-180855-2', 'publisher' => 'McGraw Hill', 'author' => 'Herbert Schildt', 'category' => 'Java']);
        $book4 = Book::create(['name' => 'C++ Primer', 'isbn' => '978-0-321-71411-4', 'publisher' => 'Addison-Wesley', 'author' => 'Stanley Lippman', 'category' => 'C++']);

        // Students
        $student1 = Student::create(['name' => 'Shyam Vinay', 'email' => 'shyam@gmail.com', 'phone' => '9876543210', 'address' => 'Delhi, India', 'status' => 'Active']);
        $student2 = Student::create(['name' => 'Satyam Kumar', 'email' => 'satyam@gmail.com', 'phone' => '8765432109', 'address' => 'Noida, India', 'status' => 'Active']);
        $student3 = Student::create(['name' => 'Ankit Singh', 'email' => 'ankit@gmail.com', 'phone' => '7654321098', 'address' => 'Patna, India', 'status' => 'Inactive']);

        // Book Loans
        BookLoan::create([
            'book_id' => $book1->id,
            'student_id' => $student1->id,
            'loan_date' => '2026-06-10',
            'return_date' => '2026-06-30',
            'status' => 'Active'
        ]);
        BookLoan::create([
            'book_id' => $book2->id,
            'student_id' => $student2->id,
            'loan_date' => '2026-06-12',
            'return_date' => '2026-06-25',
            'status' => 'Returned'
        ]);

        // Subscriptions
        Subscription::create([
            'student_id' => $student1->id,
            'amount' => 500.00,
            'start_date' => '2026-06-10',
            'end_date' => '2026-07-10',
            'status' => 'Active'
        ]);
        Subscription::create([
            'student_id' => $student2->id,
            'amount' => 600.00,
            'start_date' => '2026-06-10',
            'end_date' => '2026-07-20',
            'status' => 'Expired'
        ]);
    }
}
