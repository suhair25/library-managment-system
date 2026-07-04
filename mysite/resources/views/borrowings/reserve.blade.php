@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1><i class="bi bi-bookmark-plus me-2"></i>Reserve Book</h1>
    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<div class="alert alert-warning">
    <i class="bi bi-info-circle me-2"></i>Reservations are only available for books with no copies currently available.
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('borrowing.storeReserve') }}" method="POST" class="needs-validation" novalidate>
            @csrf

            @if($isStaff)
            <div class="mb-3">
                <label class="form-label">Select Member *</label>
                <select name="member_id" class="form-select" required>
                    <option value="">-- Choose Member --</option>
                    @foreach($members as $m)
                    <option value="{{ $m->id }}">{{ $m->member_code }} - {{ $m->full_name }}</option>
                    @endforeach
                </select>
            </div>
            @else
            <input type="hidden" name="member_id" value="{{ (int) $defaultMemberId }}">
            @endif

            <div class="mb-3">
                <label class="form-label">Select Book (Unavailable) *</label>
                <select name="book_id" class="form-select" required>
                    <option value="">-- Choose Book --</option>
                    @foreach($books as $b)
                    <option value="{{ $b->id }}">{{ $b->title }} - {{ $b->author }}</option>
                    @endforeach
                </select>
                @if($books->isEmpty())
                <small class="text-muted">All books are currently available. No reservations needed.</small>
                @endif
            </div>

            <button type="submit" class="btn btn-warning" @disabled($books->isEmpty())>
                <i class="bi bi-bookmark-plus"></i> Reserve Book
            </button>
        </form>
    </div>
</div>
@endsection
