@extends('layouts.layout')
@section('title', 'Trash — Deleted Books')
@section('content')
<div class="d-flex align-items-centerjustify-content-between mb-4">
<div>
<h1 class="h3 fw-bold mb-0">
<i class="bi bi-trash3 me-2"></i>Trash
</h1>
<p class="text-muted small mb-0">Soft-deleted books — restore or permanently delete them.</p>
</div>
<a href="{{ route('books.index') }}" class="btnbtn-outline-secondary">
<i class="bi bi-arrow-left me-1"></i> Back to Inventory
</a>
</div>
<div class="card shadow-sm">
<div class="card-body p-0">
<div class="table-responsive">
<table class="table table-hover align-middlemb-0">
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
<tbody> @forelse($books as $book)
<tr class="text-muted">
<td class="ps-4">
<span class="fw-semiboldtext-secondary">{{ $book->title }}</span>
</td>
<td>{{ $book->author }}</td>
<td><code class="small">{{ $book->isbn}}</code></td>
<td>{{ $book->genre }}</td>
<td class="text-danger small">
{{ $book->deleted_at->format('d M Y, h:iA') }}
</td>
<td class="text-end pe-4">
<div class="d-flex gap-2justify-content-end">
{{-- Restore button --}}
<form action="{{ route('books.restore',$book->id) }}" method="POST"> @csrf @method('PATCH')
<button type="submit" class="btnbtn-sm btn-outline-success"
title="Restore">
<i class="bibi-arrow-counterclockwise me-1"></i> Restore
</button>
</form>
{{-- Permanently Delete button --}}
<form action="{{route('books.forceDelete', $book->id) }}" method="POST"
onsubmit="returnconfirm('Permanently delete \'{{ addslashes($book->title)}}\'? This CANNOT be undone.')"> @csrf @method('DELETE')
<button type="submit" class="btnbtn-sm btn-outline-danger"
title="Delete permanently">
<i class="bi bi-x-circleme-1"></i> Delete Forever
</button>
</form>
</div>
</td>
</tr> @empty
<tr>
<td colspan="6" class="text-center py-5">
<i class="bi bi-check-circle display-6text-success d-block mb-2"></i>
<p class="text-muted mb-0">Trash is empty. No deleted books.</p>
</td>
</tr> @endforelse
</tbody>
</table>
</div>
{{-- Pagination --}} @if($books->hasPages())
<div class="d-flex align-items-centerjustify-content-between px-4 py-3 border-top">
<p class="text-muted small mb-0"> Showing {{ $books->firstItem() }}–{{$books->lastItem() }}
of {{ $books->total() }} deleted {{Str::plural('book', $books->total()) }}
</p>
{{ $books->links('pagination::bootstrap-5') }}
</div> @endif
</div>
</div>
@endsection