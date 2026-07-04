@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1><i class="bi bi-arrow-return-left me-2"></i>Return Book</h1>
    <a href="{{ route('borrowing.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th>Member</th><th>Book</th><th>Due Date</th><th>Status</th><th>Action</th></tr>
                </thead>
                <tbody>
                    @forelse($borrowings as $b)
                    <tr class="{{ $b->status === 'overdue' ? 'table-danger' : '' }}">
                        <td>{{ $b->member->full_name }}</td>
                        <td>{{ $b->book->title }}</td>
                        <td>{{ $b->due_date?->format('Y-m-d') }}</td>
                        <td><span class="badge badge-{{ $b->status }}">{{ ucfirst($b->status) }}</span></td>
                        <td>
                            <form action="{{ route('borrowing.storeReturn') }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="borrowing_id" value="{{ $b->id }}">
                                <button type="submit" class="btn btn-sm btn-success" data-confirm="Confirm return of this book?">
                                    <i class="bi bi-check"></i> Return
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-4 text-muted">No books to return.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
