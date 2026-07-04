@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1><i class="bi bi-currency-rupee me-2"></i>{{ $canManage ? 'Fine Management' : 'My Fines' }}</h1>
</div>

<div class="alert alert-info">
    Fine rate: <strong>Rs.{{ number_format($fineRate, 0) }} per overdue day</strong>
</div>

<div class="search-bar">
    <form method="GET" action="{{ route('fine.index') }}" class="row g-3 align-items-end">
        @if($canManage)
        <div class="col-md-5">
            <label class="form-label">Search Member</label>
            <input type="text" name="search" class="form-control" value="{{ $search }}">
        </div>
        @endif
        <div class="col-md-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="">All</option>
                <option value="unpaid" @selected($status === 'unpaid')>Unpaid</option>
                <option value="paid" @selected($status === 'paid')>Paid</option>
            </select>
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Filter</button>
            <a href="{{ route('fine.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between">
        <span>Fines List</span>
        <small class="text-muted">
            @if($fines->total() === 0) No records found. @else Showing {{ $fines->firstItem() }}-{{ $fines->lastItem() }} of {{ $fines->total() }} @endif
        </small>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        @if($canManage)<th>Member</th>@endif
                        <th>Book</th>
                        <th>Days Overdue</th>
                        <th>Amount (Rs.)</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fines as $f)
                    <tr>
                        @if($canManage)
                        <td>{{ $f->member->full_name }} <small class="text-muted">({{ $f->member->member_code }})</small></td>
                        @endif
                        <td>{{ $f->borrowing->book->title }}</td>
                        <td>{{ $f->days_overdue }}</td>
                        <td><strong>Rs.{{ number_format((float) $f->amount, 2) }}</strong></td>
                        <td><span class="badge badge-{{ $f->status }}">{{ ucfirst($f->status) }}</span></td>
                        <td>
                            @if($f->status === 'unpaid')
                            <form action="{{ route('fine.pay', $f) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success" data-confirm="Record payment of Rs.{{ number_format((float) $f->amount, 2) }}?">
                                    <i class="bi bi-cash"></i> Pay
                                </button>
                            </form>
                            @else
                            <small class="text-muted">{{ $f->paid_at?->format('Y-m-d H:i') }}</small>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="{{ $canManage ? 6 : 5 }}" class="text-center py-4 text-muted">No fines found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{ $fines->links() }}
@endsection

@push('scripts')
<script src="{{ asset('assets/js/fines.js') }}"></script>
@endpush
