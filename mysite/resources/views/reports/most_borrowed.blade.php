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
                        <th>#</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>ISBN</th>
                        <th>Borrow Count</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $i => $row)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $row->title }}</td>
                        <td>{{ $row->author }}</td>
                        <td><code>{{ $row->isbn }}</code></td>
                        <td><strong>{{ $row->borrow_count }}</strong></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-4">No data available.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
