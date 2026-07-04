@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1>{{ $reportTitle }}</h1>
    <div>
        <button onclick="window.print()" class="btn btn-outline-secondary btn-sm"><i class="bi bi-printer"></i> Print</button>
        <a href="{{ route('report.index') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
    </div>
</div>

<div class="report-header">
    <h2>Library Management ERP System</h2>
    <p>{{ $reportTitle }} — Generated on {{ now()->format('F j, Y') }}</p>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped report-table mb-0">
                <thead>
                    <tr><th>Member</th><th>Book</th><th>Days Overdue</th><th>Amount (Rs.)</th><th>Contact</th></tr>
                </thead>
                <tbody>
                    @forelse($data as $row)
                    <tr>
                        <td>{{ $row->full_name }} ({{ $row->member_code }})</td>
                        <td>{{ $row->book_title }}</td>
                        <td>{{ $row->days_overdue }}</td>
                        <td><strong>Rs.{{ number_format((float) $row->amount, 2) }}</strong></td>
                        <td>{{ $row->phone ?? $row->email }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-4">No outstanding fines.</td></tr>
                    @endforelse
                    @if($data->isNotEmpty())
                    <tr class="table-warning fw-bold">
                        <td colspan="3" class="text-end">Total Outstanding:</td>
                        <td colspan="2">Rs.{{ number_format($data->sum('amount'), 2) }}</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
