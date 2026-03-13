@extends('layouts.layout')
@section('title', 'Edit: ' . $book->title)
@section('content')

<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="{{ route('books.index') }}" class="text-decoration-none">All Books</a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('books.show', $book->id) }}" class="text-decoration-none">
                {{ Str::limit($book->title, 40) }}
            </a>
        </li>
        <li class="breadcrumb-item active">Edit</li>
    </ol>
</nav>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card shadow-sm">

            <div class="card-header bg-white border-bottom py-3">
                <h4 class="fw-bold mb-0">
                    <i class="bi bi-pencil me-2 text-dark"></i>Edit Book
                </h4>
            </div>

            <div class="card-body p-4">
                {{-- Validation errors --}}
                @if($errors->any())
                    <div class="alert alert-danger mb-4">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('books.update', $book->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Title</label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $book->title) }}">
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Author</label>
                        <input type="text" name="author" class="form-control @error('author') is-invalid @enderror"
                               value="{{ old('author', $book->author) }}">
                        @error('author')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">ISBN</label>
                        <input type="text" name="isbn" class="form-control @error('isbn') is-invalid @enderror"
                               value="{{ old('isbn', $book->isbn) }}">
                        @error('isbn')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Genre</label>
                        <input type="text" name="genre" class="form-control @error('genre') is-invalid @enderror"
                               value="{{ old('genre', $book->genre) }}">
                        @error('genre')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Published Year</label>
                        <input type="number" name="published_year" class="form-control @error('published_year') is-invalid @enderror"
                               value="{{ old('published_year', $book->published_year) }}">
                        @error('published_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror">
                            <option value="available"     {{ old('status', $book->status) === 'available'     ? 'selected' : '' }}>Available</option>
                            <option value="checked_out"   {{ old('status', $book->status) === 'checked_out'   ? 'selected' : '' }}>Checked Out</option>
                            <option value="archived"      {{ old('status', $book->status) === 'archived'      ? 'selected' : '' }}>Archived</option>
                        </select>
                        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-dark">
                            <i class="bi bi-check-lg me-1"></i> Save Changes
                        </button>
                        <a href="{{ route('books.show', $book->id) }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x me-1"></i> Cancel
                        </a>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>
@endsection