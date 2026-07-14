@extends('layouts.app')

@section('title', 'Library MS - Edit Book')

@section('content')
<div class="row dashboard-counts">
    <div class="col-md-12">
        <h4 class="fw-bold text-uppercase">Edit Book</h4>
    </div>
    <div class="col-md-12">
        <div class="card">
            <h5 class="card-header">Edit Form</h5>
            <div class="card-body">
                <form action="{{ route('books.update', $book->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="bookName" class="form-label">Book Name</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="bookName" name="name" value="{{ old('name', $book->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="isbn" class="form-label">ISBN Number</label>
                                <input type="text" class="form-control @error('isbn') is-invalid @enderror" id="isbn" name="isbn" value="{{ old('isbn', $book->isbn) }}" required>
                                @error('isbn')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="publisher" class="form-label">Publisher Name</label>
                                <input type="text" class="form-control @error('publisher') is-invalid @enderror" id="publisher" name="publisher" value="{{ old('publisher', $book->publisher) }}" required>
                                @error('publisher')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="author" class="form-label">Author Name</label>
                                <input type="text" class="form-control @error('author') is-invalid @enderror" id="author" name="author" value="{{ old('author', $book->author) }}" required>
                                @error('author')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="category" class="form-label">Category / Course</label>
                                <select id="category" name="category" class="form-control @error('category') is-invalid @enderror" required>
                                    <option value="" disabled>--Select--</option>
                                    <option value="PHP" {{ old('category', $book->category) === 'PHP' ? 'selected' : '' }}>PHP</option>
                                    <option value="Python" {{ old('category', $book->category) === 'Python' ? 'selected' : '' }}>Python</option>
                                    <option value="Java" {{ old('category', $book->category) === 'Java' ? 'selected' : '' }}>Java</option>
                                    <option value="C++" {{ old('category', $book->category) === 'C++' ? 'selected' : '' }}>C++</option>
                                </select>
                                @error('category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 mt-3">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('books.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
