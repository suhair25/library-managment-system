@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1><i class="bi bi-book me-2"></i>Issue Book</h1>
    <a href="{{ route('borrowing.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<div class="alert alert-info">
    <i class="bi bi-info-circle me-2"></i>
    Due date is automatically set to <strong>{{ config('library.loan_days') }} days</strong> from issue date.
    Max <strong>{{ config('library.max_borrowings') }}</strong> active borrowings per member.
    Members with unpaid fines cannot borrow.
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('borrowing.storeIssue') }}" method="POST" class="needs-validation" novalidate>
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Select Member *</label>
                    <select name="member_id" class="form-select" required id="memberSelect">
                        <option value="">-- Choose Member --</option>
                        @foreach($members as $m)
                        <option value="{{ $m->id }}">{{ $m->member_code }} - {{ $m->full_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Select Book *</label>
                    <select name="book_id" class="form-select" required id="bookSelect">
                        <option value="">-- Choose Book --</option>
                        @foreach($books as $b)
                        <option value="{{ $b->id }}">{{ $b->title }} ({{ $b->available_copies }} available)</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Issue Book</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/borrowings.js') }}"></script>
@endpush
