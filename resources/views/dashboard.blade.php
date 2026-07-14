@extends('layouts.app')

@section('title', 'Library MS - Dashboard')

@section('content')
<div class="row dashboard-counts">
    <div class="col-md-12">
        <h4 class="fw-bold text-uppercase">Dashboard</h4>
        <p class="fw-semi-bold">Statistics of the system</p>
    </div>

    <div class="col-md-3">
        <div class="card">
            <div class="card-body text-center">
                <h5 class="card-title text-uppercase text-muted">
                    Total Books
                </h5>
                <h1>{{ $totalBooks }}</h1>
                <a href="{{ route('books.index') }}" class="card-link link-underline-light text-dark">View More</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body text-center">
                <h5 class="card-title text-uppercase text-muted">
                    Total Students
                </h5>
                <h1>{{ $totalStudents }}</h1>
                <a href="{{ route('students.index') }}" class="card-link link-underline-light text-dark">View More</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body text-center">
                <h5 class="card-title text-uppercase text-muted">
                    Total Revenue
                </h5>
                <h1><i class="fa-solid fa-indian-rupee-sign fs-3"></i> {{ number_format($totalRevenue, 2) }}</h1>
                <a href="{{ route('subscriptions.index') }}" class="card-link link-underline-light text-dark">View More</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body text-center">
                <h5 class="card-title text-uppercase text-muted">
                    Total Books Loan
                </h5>
                <h1>{{ $totalLoans }}</h1>
                <a href="{{ route('loans.index') }}" class="card-link link-underline-light text-dark">View More</a>
            </div>
        </div>
    </div>
</div>

<!-- Tabs -->
<div class="row mt-5 dashboard-tabs">
    <div class="col-md-12">
        <ul class="nav nav-tabs" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link text-uppercase active fw-bold" id="recent-students"
                    data-bs-toggle="tab" data-bs-target="#recent-students-pane" type="button" role="tab"
                    aria-controls="recent-students-pane" aria-selected="true">
                    New Students
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link text-uppercase fw-bold" id="recent-loans" data-bs-toggle="tab"
                    data-bs-target="#recent-loans-pane" type="button" role="tab"
                    aria-controls="recent-loans-pane" aria-selected="false">
                    Recent Loans
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link text-uppercase fw-bold" id="recent-subs" data-bs-toggle="tab"
                    data-bs-target="#recent-subs-pane" type="button" role="tab"
                    aria-controls="recent-subs-pane" aria-selected="false">
                    Recent Subscriptions
                </button>
            </li>
        </ul>
        <div class="tab-content" id="myTabContent">
            <div class="tab-pane fade show active" id="recent-students-pane" role="tabpanel"
                aria-labelledby="recent-students" tabindex="0">
                <div class="table-responsive">
                    <table class="table">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Registered On</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($newStudents as $index => $student)
                                <tr>
                                    <th scope="row">{{ $index + 1 }}</th>
                                    <td>{{ $student->name }}</td>
                                    <td>{{ $student->email }}</td>
                                    <td>{{ $student->created_at->format('d-m-Y, h:i A') }}</td>
                                    <td>
                                        <span class="badge text-bg-{{ $student->status === 'Active' ? 'success' : 'danger' }}">
                                            {{ $student->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">No students registered yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="tab-pane fade" id="recent-loans-pane" role="tabpanel" aria-labelledby="recent-loans"
                tabindex="0">
                <div class="table-responsive">
                    <table class="table">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Book Name</th>
                                <th scope="col">Student Name</th>
                                <th scope="col">Loan Date On</th>
                                <th scope="col">Due Date</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentLoans as $index => $loan)
                                <tr>
                                    <th scope="row">{{ $index + 1 }}</th>
                                    <td>{{ $loan->book->name }}</td>
                                    <td>{{ $loan->student->name }}</td>
                                    <td>{{ \Carbon\Carbon::parse($loan->loan_date)->format('d-m-Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($loan->return_date)->format('d-m-Y') }}</td>
                                    <td>
                                        <span class="badge text-bg-{{ $loan->status === 'Active' ? 'success' : 'warning' }}">
                                            {{ $loan->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">No books loaned yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="tab-pane fade" id="recent-subs-pane" role="tabpanel" aria-labelledby="recent-subs"
                tabindex="0">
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
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentSubscriptions as $index => $sub)
                                <tr>
                                    <th scope="row">{{ $index + 1 }}</th>
                                    <td>{{ $sub->student->name }}</td>
                                    <td><i class="fa-solid fa-indian-rupee-sign"></i> {{ number_format($sub->amount, 2) }}</td>
                                    <td>{{ \Carbon\Carbon::parse($sub->start_date)->format('d-m-Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($sub->end_date)->format('d-m-Y') }}</td>
                                    <td>
                                        <span class="badge text-bg-{{ $sub->status === 'Active' ? 'success' : 'danger' }}">
                                            {{ $sub->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">No subscriptions yet.</td>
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
