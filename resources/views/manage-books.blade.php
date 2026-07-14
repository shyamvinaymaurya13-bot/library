@extends('layouts.app')

@section('title', 'Library MS - Manage Books')

@section('content')
<div class="row dashboard-counts">
    <div class="col-md-12">
        <h4 class="fw-bold text-uppercase">Manage Books</h4>
    </div>
    <div class="col-md-12">
        <div class="card">
            <h5 class="card-header">All Books</h5>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Book Name</th>
                                <th scope="col">Publisher Name</th>
                                <th scope="col">Author Name</th>
                                <th scope="col">ISBN No</th>
                                <th scope="col">Category</th>
                                <th scope="col" colspan="2" class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($books as $index => $book)
                                <tr>
                                    <th scope="row">{{ $index + 1 }}</th>
                                    <td>{{ $book->name }}</td>
                                    <td>{{ $book->publisher }}</td>
                                    <td>{{ $book->author }}</td>
                                    <td>{{ $book->isbn }}</td>
                                    <td>{{ $book->category }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('books.edit', $book->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                    </td>
                                    <td class="text-center">
                                        <form action="{{ route('books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this book?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted">No books found in the database. <a href="{{ route('books.create') }}">Add one now</a>.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
