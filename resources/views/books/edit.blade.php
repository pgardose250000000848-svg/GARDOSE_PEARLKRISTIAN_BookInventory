@extends('layouts.layout')

@section('title', 'Edit Book')

@section('content')

<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="{{ route('books.index') }}" class="text-decoration-none">All Books</a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('books.show', $book->id) }}" class="text-decoration-none">
                {{ Str::limit($book->title, 30) }}
            </a>
        </li>
        <li class="breadcrumb-item active">Edit</li>
    </ol>
</nav>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header bg-white border-bottom py-3">
                <h4 class="fw-bold mb-0">Edit Book</h4>
                <p class="text-muted small mb-0 mt-1">Editing: <strong>{{ $book->title }}</strong></p>
            </div>
            <div class="card-body p-4">

                @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Please fix the following errors:</strong>
                    <ul class="mb-0 ps-3 mt-1">
                        @foreach($errors->all() as $error)
                            <li class="small">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('books.update', $book->id) }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">
                            Title <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="title" name="title"
                               value="{{ old('title', $book->title) }}"
                               class="form-control @error('title') is-invalid @enderror"
                               placeholder="e.g. The Great Gatsby">
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="author" class="form-label fw-semibold">
                            Author <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="author" name="author"
                               value="{{ old('author', $book->author) }}"
                               class="form-control @error('author') is-invalid @enderror"
                               placeholder="e.g. F. Scott Fitzgerald">
                        @error('author')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="isbn" class="form-label fw-semibold">
                            ISBN <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="isbn" name="isbn"
                               value="{{ old('isbn', $book->isbn) }}"
                               class="form-control @error('isbn') is-invalid @enderror"
                               placeholder="e.g. 978-3-16-148410-0">
                        @error('isbn')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-sm-7">
                            <label for="genre" class="form-label fw-semibold">
                                Genre <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="genre" name="genre"
                                   value="{{ old('genre', $book->genre) }}"
                                   class="form-control @error('genre') is-invalid @enderror"
                                   placeholder="e.g. Fiction, Fantasy, Science">
                            @error('genre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-sm-5">
                            <label for="published_year" class="form-label fw-semibold">
                                Published Year <span class="text-danger">*</span>
                            </label>
                            <input type="number" id="published_year" name="published_year"
                                   value="{{ old('published_year', $book->published_year) }}"
                                   class="form-control @error('published_year') is-invalid @enderror"
                                   min="1000" max="{{ date('Y') }}">
                            @error('published_year')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="status" class="form-label fw-semibold">
                            Status <span class="text-danger">*</span>
                        </label>
                        <select id="status" name="status"
                                class="form-select @error('status') is-invalid @enderror">
                            @foreach(['available' => 'Available', 'checked_out' => 'Checked Out', 'archived' => 'Archived'] as $val => $label)
                            <option value="{{ $val }}"
                                    {{ old('status', $book->status) === $val ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                            @endforeach
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-dark px-4">Update Book</button>
                        <a href="{{ route('books.show', $book->id) }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection