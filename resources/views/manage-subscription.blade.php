@extends('layouts.app')

@section('title', 'Library MS - Manage Subscriptions')

@section('content')
<div class="row dashboard-counts">
    <div class="col-md-12">
        <h4 class="fw-bold text-uppercase">Manage Subscriptions</h4>
    </div>
    <div class="col-md-12">
        <div class="card">
            <h5 class="card-header">All Subscriptions</h5>
            <div class="card-body">
                <div class="table-responsive">
                <table class="table">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Student Name</th>
                            <th scope="col">Amount</th>
                            <th scope="col">Start Date</th>
                            <th scope="col">End Date</th>
                            <th scope="col">Status</th>
                            <th scope="col" colspan="2" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($subscriptions as $index => $subscription)
                            <tr>
                                <th scope="row">{{ $index + 1 }}</th>
                                <td>{{ $subscription->student->name ?? 'Student deleted' }}</td>
                                <td><i class="fa-solid fa-indian-rupee-sign"></i> {{ number_format($subscription->amount, 2) }}</td>
                                <td>{{ \Carbon\Carbon::parse($subscription->start_date)->format('d-m-Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($subscription->end_date)->format('d-m-Y') }}</td>
                                <td>
                                    <span class="badge text-bg-{{ $subscription->status === 'Active' ? 'success' : 'danger' }}">
                                        {{ $subscription->status }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('subscriptions.edit', $subscription->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                </td>
                                <td class="text-center">
                                    <form action="{{ route('subscriptions.destroy', $subscription->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this subscription?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted">No subscriptions found. <a href="{{ route('subscriptions.create') }}">Add subscription now</a>.</td>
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
