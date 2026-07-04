@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1><i class="bi bi-arrow-left-right me-2"></i>Borrow & Return</h1>
    <div>
        <a href="{{ route('borrowing.issue') }}" class="btn btn-primary"><i class="bi bi-plus"></i> Issue Book</a>
        <a href="{{ route('borrowing.returnPage') }}" class="btn btn-success"><i class="bi bi-arrow-return-left"></i> Return Book</a>
        <a href="{{ route('borrowing.reserve') }}" class="btn btn-warning"><i class="bi bi-bookmark-plus"></i> Reserve</a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">Active Borrowings</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th>Member</th><th>Book</th><th>Issued</th><th>Due</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @forelse($borrowings as $b)
                    <tr class="{{ $b->status === 'overdue' ? 'table-danger' : '' }}">
                        <td>{{ $b->member->full_name }} <small class="text-muted">({{ $b->member->member_code }})</small></td>
                        <td>{{ $b->book->title }}</td>
                        <td>{{ $b->issue_date?->format('Y-m-d') }}</td>
                        <td>{{ $b->due_date?->format('Y-m-d') }}</td>
                        <td><span class="badge badge-{{ $b->status }}">{{ ucfirst($b->status) }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-4 text-muted">No active borrowings.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if($reservations->isNotEmpty())
<div class="card">
    <div class="card-header">Active Reservations</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-sm mb-0">
                <thead><tr><th>Member</th><th>Book</th><th>Reserved On</th></tr></thead>
                <tbody>
                    @foreach($reservations as $r)
                    <tr>
                        <td>{{ $r->reservedFor->full_name }}</td>
                        <td>{{ $r->book->title }}</td>
                        <td>{{ $r->created_at }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

{{ $borrowings->links() }}
@endsection
