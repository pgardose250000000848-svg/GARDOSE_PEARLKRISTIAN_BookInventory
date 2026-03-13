@extends('layouts.layout')
@section('title', 'Add Book')
@section('content')
{{-- Breadcrumb --}}
<nav aria-label="breadcrumb" class="mb-4">
<ol class="breadcrumb">
<li class="breadcrumb-item">
<a href="{{ route('books.index') }}"class="text-decoration-none">All Books</a>
</li>
<li class="breadcrumb-item active">Add Book</li>
</ol>
</nav>
<div class="row justify-content-center">
<div class="col-lg-7">
<div class="card shadow-sm">
<div class="card-header bg-white border-bottompy-3">
<h4 class="fw-bold mb-0">
<i class="bi bi-plus-circle me-2text-dark">
    </i>Add New Book
    </h4>
</div>
<div class="card-body p-4">
{{-- Validation error summary --}} @if($errors->any())
<div class="alert alert-danger">
<div class="d-flex align-items-center gap-2mb-2">
<i class="bibi-exclamation-triangle-fill"></i>
<strong>Please fix the following errors:</strong>
</div>
<ul class="mb-0 ps-3"> 
    @foreach($errors->all() as $error)
    <li class="small">{{ $error }}</li> @endforeach
</ul>
</div> 
    @endif
{{-- Form: POST to books.store --}}
<form action="{{ route('books.store') }}"method="POST" novalidate> @csrf
{{-- Title --}}
<div class="mb-3">
<label for="title" class="form-labelfw-semibold"> Title <span
class="text-danger">*</span>
</label>
<input type="text" 
    id="title"
    name="title"
    value="{{ old('title') }}"
    class="form-control @error('title')
    is-invalid @enderror"
placeholder="e.g. Starwars"> @error('title')
<div class="invalid-feedback">{{
$message }}</div> @enderror
</div>
{{-- Author --}}
<div class="mb-3">
<label for="author" class="form-label
fw-semibold"> Author <span
class="text-danger">*</span>
</label>
<input type="text"
id="author"
name="author"
value="{{ old('author') }}"
class="form-control @error('author')
is-invalid @enderror"
placeholder="e.g. Voldemort"> @error('author')
<div class="invalid-feedback">{{
$message }}</div> @enderror
</div>
{{-- ISBN --}}
<div class="mb-3">
<label for="isbn" class="form-label
fw-semibold">
ISBN <span
class="text-danger">*</span>
</label>
<input type="text"
id="isbn"
name="isbn"
value="{{ old('isbn') }}"
class="form-control @error('isbn')
is-invalid @enderror"
placeholder="e.g.
978-3-16-148410-0"> @error('isbn')
<div class="invalid-feedback">{{
$message }}</div> @enderror
</div>
{{-- Genre + Published Year --}}
<div class="row g-3 mb-3">
<div class="col-sm-7">
<label for="genre" class="form-label
fw-semibold"> Genre <span
class="text-danger">*</span>
</label>
<input type="text"
id="genre"
name="genre"
value="{{ old('genre') }}"
class="form-control @error('genre')
is-invalid @enderror"
placeholder="e.g. Fiction, Fantasy, Science"> @error('genre')
<div class="invalid-feedback">{{
$message }}</div>@enderror
</div>
<div class="col-sm-5">
<label for="published_year"
class="form-label fw-semibold"> Published Year <span
class="text-danger">*</span>
</label>
<input type="number"
id="published_year"
name="published_year"
value="{{ old('published_year') }}"
class="form-control @error('published_year') is-invalid @enderror"
placeholder="{{ date('Y') }}" min="1000" max="{{ date('Y') }}"> @error('published_year')
<div class="invalid-feedback">{{
$message }}</div>@enderror
</div>
</div>
{{-- Status --}}
<div class="mb-4">
<label for="status" class="form-label
fw-semibold"> Status <span
class="text-danger">*</span>
</label>
<select id="status"
name="status"
class="form-select @error('status')
is-invalid @enderror">
<option value="" disabled {{ old('status')
? '' : 'selected' }}> — Select status — </option> 
@foreach(['available' => 'Available', 'checked_out' => 'Checked Out', 'archived' => 'Archived'] as $val => $label)
<option value="{{ $val }}" {{ old('status') === $val ? 'selected' : '' }}>
{{ $label }}
</option> @endforeach
</select> @error('status')
<div class="invalid-feedback">{{
$message }}</div> @enderror
</div>
<div class="d-flex gap-2">
<button type="submit" class="btn btn-dark
px-4">
<i class="bi bi-check-lg me-1"></i> Save Book
</button>
<a href="{{ route('books.index') }}"
class="btn btn-outline-secondary"> Cancel
</a>
</div>
</form>
</div>
</div>
</div>
</div>
@endsection