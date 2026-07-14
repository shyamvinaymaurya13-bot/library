@extends('layouts.app')

@section('title', 'Library MS - Add Book Loan')

@section('content')
<div class="row dashboard-counts">
    <div class="col-md-12">
        <h4 class="fw-bold text-uppercase">Add Book Loan</h4>
    </div>
    <div class="col-md-12">
        <div class="card">
            <h5 class="card-header">Fill This Form</h5>
            <div class="card-body">
                <form action="{{ route('loans.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="bookSelect" class="form-label">Select Book</label>
                                <select id="bookSelect" name="book_id" class="form-control @error('book_id') is-invalid @enderror" required>
                                    <option value="" disabled selected>--Select Book--</option>
                                    @foreach($books as $book)
                                        <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                                            {{ $book->name }} (ISBN: {{ $book->isbn }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('book_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="studentSelect" class="form-label">Select Student</label>
                                <select id="studentSelect" name="student_id" class="form-control @error('student_id') is-invalid @enderror" required>
                                    <option value="" disabled selected>--Select Student--</option>
                                    @foreach($students as $student)
                                        <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                            {{ $student->name }} ({{ $student->email }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('student_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="loanDate" class="form-label">Loan Date</label>
                                <input type="date" class="form-control @error('loan_date') is-invalid @enderror" id="loanDate" name="loan_date" value="{{ old('loan_date', date('Y-m-d')) }}" required>
                                @error('loan_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="returnDate" class="form-label">Return/Due Date</label>
                                <input type="date" class="form-control @error('return_date') is-invalid @enderror" id="returnDate" name="return_date" value="{{ old('return_date') }}" required>
                                @error('return_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select id="status" name="status" class="form-control @error('status') is-invalid @enderror" required>
                                    <option value="Active" {{ old('status', 'Active') === 'Active' ? 'selected' : '' }}>Active</option>
                                    <option value="Returned" {{ old('status') === 'Returned' ? 'selected' : '' }}>Returned</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 mt-3">
                        <button type="submit" class="btn btn-success">Save</button>
                        <a href="{{ route('loans.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
