@extends('layouts.layout')

@section('title', 'All Books')

@section('content')

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 fw-bold mb-0">Book Inventory</h1>
        <p class="text-muted small mb-0">{{ $books->total() }} {{ Str::plural('book', $books->total()) }} found</p>
    </div>
    <a href="{{ route('books.create') }}" class="btn btn-dark">Add Book</a>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body py-3">
        <form action="{{ route('books.index') }}" method="GET" class="d-flex gap-2">
            <input type="text"
                   name="search"
                   value="{{ $search }}"
                   class="form-control"
                   placeholder="Search by title or author...">
            <button type="submit" class="btn btn-dark px-4">Search</button>
            @if($search)
            <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Clear</a>
            @endif
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>ISBN</th>
                        <th>Genre</th>
                        <th>Year</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($books as $book)
                    <tr>
                        <td class="ps-4 text-muted small">{{ $books->firstItem() + $loop->index }}</td>
                        <td>
                            <a href="{{ route('books.show', $book->id) }}"
                               class="fw-semibold text-dark text-decoration-none">
                                {{ $book->title }}
                            </a>
                        </td>
                        <td class="text-muted">{{ $book->author }}</td>
                        <td><code class="small">{{ $book->isbn }}</code></td>
                        <td>{{ $book->genre }}</td>
                        <td>{{ $book->published_year }}</td>
                        <td>
                            @if($book->status === 'available')
                                <span class="badge bg-success">Available</span>
                            @elseif($book->status === 'checked_out')
                                <span class="badge bg-warning text-dark">Checked Out</span>
                            @else
                                <span class="badge bg-danger">Archived</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-flex gap-1 justify-content-end">
                                <a href="{{ route('books.show', $book->id) }}"
                                   class="btn btn-sm btn-outline-secondary">View</a>
                                <a href="{{ route('books.edit', $book->id) }}"
                                   class="btn btn-sm btn-outline-primary">Edit</a>
                                <form action="{{ route('books.destroy', $book->id) }}" method="POST"
                                      onsubmit="return confirm('Move \'{{ addslashes($book->title) }}\' to trash?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <p class="text-muted mb-1">
                                @if($search)
                                    No books found for <strong>"{{ $search }}"</strong>.
                                @else
                                    No books in inventory yet.
                                @endif
                            </p>
                            @if($search)
                            <a href="{{ route('books.index') }}" class="btn btn-sm btn-outline-secondary mt-1">Clear search</a>
                            @else
                            <a href="{{ route('books.create') }}" class="btn btn-sm btn-dark mt-1">Add your first book</a>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($books->hasPages())
        <div class="d-flex align-items-center justify-content-between px-4 py-3 border-top">
            <p class="text-muted small mb-0">
                Showing {{ $books->firstItem() }}–{{ $books->lastItem() }}
                of {{ $books->total() }} {{ Str::plural('book', $books->total()) }}
            </p>
            {{ $books->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>

@endsection