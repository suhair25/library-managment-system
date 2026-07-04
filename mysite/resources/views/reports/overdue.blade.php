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
                    <tr>
                        <th>Member</th>
                        <th>Book</th>
                        <th>Due Date</th>
                        <th>Days Overdue</th>
                        <th>Est. Fine (Rs.)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $row)
                    <tr>
                        <td>{{ $row->member->full_name }} ({{ $row->member->member_code }})</td>
                        <td>{{ $row->book->title }}</td>
                        <td>{{ $row->due_date?->format('Y-m-d') }}</td>
                        <td><span class="badge bg-danger">{{ $row->days_overdue }} days</span></td>
                        <td>Rs.{{ number_format((int) $row->days_overdue * $fineRate, 2) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-4">No overdue books.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
