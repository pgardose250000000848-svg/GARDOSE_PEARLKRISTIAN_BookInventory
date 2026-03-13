@extends('layouts.layout')

@section('title', 'Trash — Deleted Books')

@section('content')

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 fw-bold mb-0">Trash</h1>
        <p class="text-muted small mb-0">Soft-deleted books — restore or permanently delete them.</p>
    </div>
    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Back to Inventory</a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Title</th>
                        <th>Author</th>
                        <th>ISBN</th>
                        <th>Genre</th>
                        <th>Deleted At</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($books as $book)
                    <tr class="text-muted">
                        <td class="ps-4">
                            <span class="fw-semibold text-secondary">{{ $book->title }}</span>
                        </td>
                        <td>{{ $book->author }}</td>
                        <td><code class="small">{{ $book->isbn }}</code></td>
                        <td>{{ $book->genre }}</td>
                        <td class="text-danger small">{{ $book->deleted_at->format('d M Y, h:i A') }}</td>
                        <td class="text-end pe-4">
                            <div class="d-flex gap-2 justify-content-end">
                                <form action="{{ route('books.restore', $book->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-success">Restore</button>
                                </form>
                                <form action="{{ route('books.forceDelete', $book->id) }}" method="POST"
                                      onsubmit="return confirm('Permanently delete \'{{ addslashes($book->title) }}\'? This CANNOT be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete Forever</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <p class="text-muted mb-0">Trash is empty. No deleted books.</p>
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
                of {{ $books->total() }} deleted {{ Str::plural('book', $books->total()) }}
            </p>
            {{ $books->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>

@endsection