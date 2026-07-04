@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1><i class="bi bi-book me-2"></i>Book Catalogue</h1>
    @if($canEdit)
    <a href="{{ route('book.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Add Book
    </a>
    @endif
</div>

<div class="search-bar">
    <form method="GET" action="{{ route('book.index') }}" class="row g-3 align-items-end">
        <div class="col-md-5">
            <label class="form-label">Search</label>
            <input type="text" name="search" class="form-control" placeholder="Title, author, or ISBN..." value="{{ $search }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">Genre</label>
            <select name="genre" class="form-select">
                <option value="">All Genres</option>
                @foreach($genres as $g)
                <option value="{{ $g }}" @selected($genre === $g)>{{ $g }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-primary me-2"><i class="bi bi-search"></i> Search</button>
            <a href="{{ route('book.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between">
        <span>Books List</span>
        <small class="text-muted">
            @if($books->total() === 0) No records found. @else Showing {{ $books->firstItem() }}-{{ $books->lastItem() }} of {{ $books->total() }} @endif
        </small>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>ISBN</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Genre</th>
                        <th>Total</th>
                        <th>Available</th>
                        @if($canEdit)<th>Actions</th>@endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($books as $book)
                    <tr>
                        <td><code>{{ $book->isbn }}</code></td>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->author }}</td>
                        <td><span class="badge bg-secondary">{{ $book->genre }}</span></td>
                        <td>{{ $book->total_copies }}</td>
                        <td>
                            <span class="badge {{ $book->available_copies > 0 ? 'bg-success' : 'bg-danger' }}">{{ $book->available_copies }}</span>
                        </td>
                        @if($canEdit)
                        <td>
                            <a href="{{ route('book.edit', $book) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('book.destroy', $book) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" data-confirm="Delete this book?"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr><td colspan="{{ $canEdit ? 7 : 6 }}" class="text-center py-4 text-muted">No books found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{ $books->links() }}
@endsection

@push('scripts')
<script src="{{ asset('assets/js/books.js') }}"></script>
@endpush
