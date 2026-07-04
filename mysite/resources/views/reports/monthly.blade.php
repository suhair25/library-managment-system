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
                <thead><tr><th>Month</th><th>Borrowings</th></tr></thead>
                <tbody>
                    @forelse($data as $row)
                    <tr>
                        <td>{{ $row->month }}</td>
                        <td><strong>{{ $row->count }}</strong></td>
                    </tr>
                    @empty
                    <tr><td colspan="2" class="text-center py-4">No data available.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
