@extends('layouts.app')

@section('content')
@php $isEdit = $member !== null; @endphp

<div class="page-header">
    <h1><i class="bi bi-person-plus me-2"></i>{{ $isEdit ? 'Edit Member' : 'Register Member' }}</h1>
    <a href="{{ route('member.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

@if($isEdit)
<div class="row mb-3">
    <div class="col-auto">
        <form action="{{ route('member.renew', $member) }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-success btn-sm"><i class="bi bi-arrow-repeat"></i> Renew Membership</button>
        </form>
        @if($member->status !== 'suspended')
        <form action="{{ route('member.suspend', $member) }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-warning btn-sm" data-confirm="Suspend this member?"><i class="bi bi-pause-circle"></i> Suspend</button>
        </form>
        @else
        <form action="{{ route('member.activate', $member) }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-info btn-sm"><i class="bi bi-play-circle"></i> Activate</button>
        </form>
        @endif
    </div>
</div>
@endif

<div class="card mb-4">
    <div class="card-body">
        <form action="{{ $isEdit ? route('member.update', $member) : route('member.store') }}" method="POST" class="needs-validation" novalidate>
            @csrf
            @if($isEdit) @method('PUT') @endif

            @if($isEdit)
            <div class="mb-3">
                <label class="form-label">Member ID</label>
                <input type="text" class="form-control" readonly value="{{ $member->member_code }}">
            </div>
            @endif

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Full Name *</label>
                    <input type="text" name="full_name" class="form-control" required value="{{ old('full_name', $member?->full_name) }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control" required value="{{ old('email', $member?->email) }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $member?->phone) }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Membership Start</label>
                    <input type="date" name="membership_start" class="form-control" value="{{ old('membership_start', $isEdit ? $member->membership_start->format('Y-m-d') : now()->toDateString()) }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Membership Expiry</label>
                    <input type="date" name="membership_expiry" class="form-control" value="{{ old('membership_expiry', $isEdit ? $member->membership_expiry->format('Y-m-d') : now()->addYear()->toDateString()) }}">
                </div>
                @if($isEdit)
                <div class="col-md-6 mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="active" @selected($member->status === 'active')>Active</option>
                        <option value="suspended" @selected($member->status === 'suspended')>Suspended</option>
                        <option value="expired" @selected($member->status === 'expired')>Expired</option>
                    </select>
                </div>
                @endif
                <div class="col-12 mb-3">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control" rows="2">{{ old('address', $member?->address) }}</textarea>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg me-1"></i>{{ $isEdit ? 'Update Member' : 'Register Member' }}
            </button>
        </form>
    </div>
</div>

@if($isEdit && $history->isNotEmpty())
<div class="card">
    <div class="card-header"><i class="bi bi-clock-history me-2"></i>Borrowing History</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-sm mb-0">
                <thead><tr><th>Book</th><th>Issued</th><th>Due</th><th>Returned</th><th>Status</th></tr></thead>
                <tbody>
                    @foreach($history as $h)
                    <tr>
                        <td>{{ $h->book->title }}</td>
                        <td>{{ $h->issue_date?->format('Y-m-d') ?? '-' }}</td>
                        <td>{{ $h->due_date?->format('Y-m-d') ?? '-' }}</td>
                        <td>{{ $h->return_date?->format('Y-m-d') ?? '-' }}</td>
                        <td><span class="badge badge-{{ $h->status }}">{{ ucfirst($h->status) }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif
@endsection
