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
                    <tr><th>ISBN</th><th>Title</th><th>Author</th><th>Total</th><th>Available</th><th>Borrowed</th></tr>
                </thead>
                <tbody>
                    @forelse($books as $b)
                    <tr>
                        <td><code>{{ $b->isbn }}</code></td>
                        <td>{{ $b->title }}</td>
                        <td>{{ $b->author }}</td>
                        <td>{{ $b->total_copies }}</td>
                        <td>{{ $b->available_copies }}</td>
                        <td>{{ $b->total_copies - $b->available_copies }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-4">No books in inventory.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
