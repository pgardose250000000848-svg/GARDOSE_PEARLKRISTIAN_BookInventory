@extends('layouts.layout')
@section('title', $book->title)
@section('content')
{{-- Breadcrumb --}}
<nav aria-label="breadcrumb" class="mb-4">
<ol class="breadcrumb">
<li class="breadcrumb-item">
<a href="{{ route('books.index') }}"
class="text-decoration-none">All Books</a>
</li>
<li class="breadcrumb-item active">{{ Str::limit($book->title, 40) }}</li>
</ol>
</nav>
<div class="row justify-content-center">
<div class="col-lg-7">
<div class="card shadow-sm">
{{-- Card header with status badge --}}
<div class="card-header bg-white border-bottom
py-3 d-flex align-items-center
justify-content-between">
<h4 class="fw-bold mb-0">
<i class="bi bi-book me-2
text-dark"></i>Book Details
</h4>
{{-- Status badge --}} @if($book->status === 'available')
<span class="badge bg-success fs-6 px-3
py-2">Available</span> @elseif($book->status === 'checked_out')
<span class="badge bg-warning text-dark
fs-6 px-3 py-2">Checked Out</span> @else
<span class="badge bg-danger fs-6 px-3
py-2">Archived</span> @endif
</div>
<div class="card-body p-4">
{{-- Book fields --}}
<dl class="row mb-0">
<dt class="col-sm-4 text-muted small
text-uppercase fw-semibold
letter-spacing-1 mb-2">Title</dt>
<dd class="col-sm-8 fw-semibold fs-5
mb-2">{{ $book->title }}</dd>
<dt class="col-sm-4 text-muted small
text-uppercase fw-semibold mb-2"> Author
</dt>
<dd class="col-sm-8 mb-2">{{ $book->author
}}</dd>
<dt class="col-sm-4 text-muted small
text-uppercase fw-semibold mb-2">
ISBN
</dt>
<dd class="col-sm-8 mb-2">
<code>{{ $book->isbn }}</code>
</dd>
<dt class="col-sm-4 text-muted small
text-uppercase fw-semibold mb-2"> Genre
</dt>
<dd class="col-sm-8 mb-2">{{ $book->genre
}}</dd>
<dt class="col-sm-4 text-muted small
text-uppercase fw-semibold mb-2"> Published Year
</dt>
<dd class="col-sm-8 mb-2">{{
$book->published_year }}</dd>
<hr class="my-3">
<dt class="col-sm-4 text-muted small
text-uppercase fw-semibold mb-2"> Record ID
</dt>
<dd class="col-sm-8 mb-2">
<code>#{{ str_pad($book->id, 5, '0', STR_PAD_LEFT) }}</code>
</dd>
{{-- Dates formatted as: d M Y, h:i A --}}
<dt class=col-sm-4 text-muted smalltext-uppercase fw-semibold mb-2"> Date Added
</dt>
<dd class="col-sm-8 mb-2">
{{ $book->created_at->format('d M Y, h:iA') }}
</dd>
<dt class="col-sm-4 text-muted smalltext-uppercase fw-semibold mb-0">
Last Updated
</dt>
<dd class="col-sm-8 mb-0">
{{ $book->updated_at->format('d M Y, h:iA') }}
</dd>
</dl>
</div>
{{-- Card footer: action buttons --}}
<div class="card-footer bg-white border-top py-3d-flex gap-2">
<a href="{{ route('books.edit', $book->id) }}"class="btn btn-dark">
<i class="bi bi-pencil me-1"></i> Edit
</a>
<a href="{{ route('books.index') }}" class="btnbtn-outline-secondary">
<i class="bi bi-arrow-left me-1"></i> Back toList
</a>
<form action="{{ route('books.destroy',$book->id) }}" method="POST"
class="ms-auto"
onsubmit="return confirm('Move \'{{addslashes($book->title) }}\' to trash?')"> @csrf @method('DELETE')
<button type="submit" class="btnbtn-outline-danger">
<i class="bi bi-trash3 me-1"></i> Delete
</button>
</form>
</div>
</div>
</div>
</div>
@endsection