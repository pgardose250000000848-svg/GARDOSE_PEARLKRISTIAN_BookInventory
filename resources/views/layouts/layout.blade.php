<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,
initial-scale=1.0">
<title>@yield('title', 'Book Inventory') — Book Inventory</title>
{{-- Bootstrap 5 CDN --}}
<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/cs
s/bootstrap.min.css"
rel="stylesheet">
{{-- Bootstrap Icons --}}
<link
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/
font/bootstrap-icons.min.css"
rel="stylesheet">
<style>
body { background-color: #f8f9fa; }
.navbar-brand { font-weight: 700; letter-spacing:
-0.5px; }
.table th { font-size: 0.75rem; text-transform:
uppercase; letter-spacing: 0.05em; color: #6c757d; }
.badge { font-size: 0.72rem; font-weight: 600; }
.card { border: 1px solid #e9ecef; border-radius:
12px; }
.btn { border-radius: 8px; }
.form-control, .form-select { border-radius: 8px; }
.page-link { border-radius: 6px !important; }
</style>
</head>
<body>
{{-- Navbar --}}
<nav class="navbar navbar-expand-lg navbar-dark
bg-dark shadow-sm">
<div class="container">
<a class="navbar-brand" href="{{
route('books.index') }}">
<i class="bi bi-book-half
me-2"></i>Book Inventory
</a>
<button class="navbar-toggler" type="button"
data-bs-toggle="collapse"
data-bs-target="#navbarNav">
<span class="navbar-toggler-icon"></span>
</button>
<div class="collapse navbar-collapse"
id="navbarNav">
<ul class="navbar-nav me-auto">
<li class="nav-item">
<a class="nav-link {{
request()->routeIs('books.index') ? 'active' : '' }}"
href="{{ route('books.index') }}">
<i class="bi bi-list-ul me-1"></i>All Books
</a>
</li>
<li class="nav-item">
<a class="nav-link {{
request()->routeIs('books.create') ? 'active' : '' }}"
href="{{ route('books.create') }}">
<i class="bi bi-plus-circle
me-1"></i>Add Book
</a>
</li>
{{-- BONUS: Trash link --}}
<li class="nav-item">
<a class="nav-link {{
request()->routeIs('books.trashed') ? 'active' : '' }}"
href="{{ route('books.trashed') }}">
<i class="bi bi-trash3 me-1"></i>Trash
</a>
</li>
</ul>
</div>
</div>
</nav>
{{-- Main content --}}
<main class="container py-4">
{{-- Flash messages --}} @if(session('success'))
<div class="alert alert-success alert-dismissible fade
show d-flex align-items-center gap-2"
role="alert">
<i class="bi bi-check-circle-fill"></i>
<span>{{ session('success') }}</span>
<button type="button" class="btn-close"
data-bs-dismiss="alert"></button>
</div> @endif
@if(session('error'))
<div class="alert alert-danger alert-dismissible fade
show d-flex align-items-center gap-2"
role="alert">
<i class="bi bi-exclamation-triangle-fill"></i>
<span>{{ session('error') }}</span>
<button type="button" class="btn-close"
data-bs-dismiss="alert"></button>
</div> @endif
@yield('content')
</main>
{{-- Bootstrap 5 JS --}}
<script
src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/b
ootstrap.bundle.min.js"></script>
</body>
</html>