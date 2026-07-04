@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1><i class="bi bi-clock-history me-2"></i>My Borrowing History</h1>
</div>

@if($member)
<div class="card mb-4">
    <div class="card-body">
        <strong>{{ $member->full_name }}</strong>
        <span class="text-muted ms-2">{{ $member->member_code }}</span>
        <span class="badge badge-{{ $member->status }} ms-2">{{ ucfirst($member->status) }}</span>
    </div>
</div>
@endif

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th>Book</th><th>ISBN</th><th>Issued</th><th>Due</th><th>Returned</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @forelse($history as $h)
                    <tr>
                        <td>{{ $h->book->title }}</td>
                        <td><code>{{ $h->book->isbn }}</code></td>
                        <td>{{ $h->issue_date?->format('Y-m-d') ?? '-' }}</td>
                        <td>{{ $h->due_date?->format('Y-m-d') ?? '-' }}</td>
                        <td>{{ $h->return_date?->format('Y-m-d') ?? '-' }}</td>
                        <td><span class="badge badge-{{ $h->status }}">{{ ucfirst($h->status) }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">No borrowing history.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
