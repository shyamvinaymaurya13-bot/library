@extends('layouts.app')

@section('title', 'Library MS - Manage Loans')

@section('content')
<div class="row dashboard-counts">
    <div class="col-md-12">
        <h4 class="fw-bold text-uppercase">Manage Book Loans</h4>
    </div>
    <div class="col-md-12">
        <div class="card">
            <h5 class="card-header">All Loans</h5>
            <div class="card-body">
                <div class="table-responsive">
                <table class="table">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Book Name</th>
                            <th scope="col">Student Name</th>
                            <th scope="col">Loan Date</th>
                            <th scope="col">Return Date</th>
                            <th scope="col">Status</th>
                            <th scope="col" colspan="2" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($loans as $index => $loan)
                            <tr>
                                <th scope="row">{{ $index + 1 }}</th>
                                <td>{{ $loan->book->name ?? 'Book deleted' }}</td>
                                <td>{{ $loan->student->name ?? 'Student deleted' }}</td>
                                <td>{{ \Carbon\Carbon::parse($loan->loan_date)->format('d-m-Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($loan->return_date)->format('d-m-Y') }}</td>
                                <td>
                                    <span class="badge text-bg-{{ $loan->status === 'Active' ? 'success' : 'secondary' }}">
                                        {{ $loan->status }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('loans.edit', $loan->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                </td>
                                <td class="text-center">
                                    <form action="{{ route('loans.destroy', $loan->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this loan record?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted">No loan records found. <a href="{{ route('loans.create') }}">Create loan record now</a>.</td>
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
