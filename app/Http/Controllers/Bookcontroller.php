<?php
namespace App\Http\Controllers;
use App\Models\Book;
use Illuminate\Http\Request;
class BookController extends Controller
{
public function index(Request $request)
{
$search = $request->input('search');
$books = Book::query() 
->when($search, function ($query, $search) {
$query->where('title', 'LIKE', "%{$search}%")
->orWhere('author', 'LIKE', "%{$search}%");
})
->latest()
->paginate(10)
->withQueryString();
return view('books.index', compact('books','search'));
}
public function create()
{
return view('books.create');
}
public function store(Request $request)
{
$validated = $request->validate(
$this->validationRules(),
$this->validationMessages()
);
Book::create($validated);
return redirect()
->route('books.index')
->with('success', 'Book "' . $validated['title'] . '" has
been added to the inventory!');
}
public function show(Book $book)
{
return view('books.show', compact('book'));
}
public function edit(Book $book)
{
return view('books.edit', compact('book'));
}
public function update(Request $request, Book $book)
{
$validated = $request->validate(
$this->validationRules($book->id),
$this->validationMessages()
);
$book->update($validated);
return redirect()
->route('books.index')
->with('success', 'Book "' . $book->title . '" has been updated successfully!');
}
public function destroy(Book $book)
{
$title = $book->title;
$book->delete();
return redirect()
->route('books.index')
->with('success', 'Book "' . $title . '" has been
removed from inventory.');
}
public function trashed()
{
$books = Book::onlyTrashed()->latest('deleted_at')->paginate(10);
return view('books.trashed', compact('books'));
}
public function restore($id)
{
$book = Book::onlyTrashed()->findOrFail($id);
$book->restore();
return redirect()
->route('books.trashed')
->with('success', 'Book "' . $book->title . '" has
been restored to inventory!');
}
public function forceDelete($id)
{
$book = Book::onlyTrashed()->findOrFail($id);
$title = $book->title;
$book->forceDelete();
return redirect()
->route('books.trashed')
->with('success', 'Book "' . $title . '" has been
permanently deleted.');
}
private function validationRules(?int $ignoreId = null):
array
{return 
[
    'title' => 'required|string|max:255',
    'author' => 'required|string|max:255',
    'isbn' => 'required|unique:books,isbn' .
    ($ignoreId ? ",{$ignoreId}" : ''),
    'genre' => 'required|string',
    'published_year' => 'required|integer|min:1000|max:' . date('Y'),
    'status' => 'required|in:available,checked_out,archived',
];
}
private function validationMessages(): array
{   
            return [
            'title.required' => 'Please enter the book title.',
            'title.max' => 'The book title must not exceed 255 characters.',
            'author.required' => 'Please enter the author\'s name.',
            'author.max' => 'The author\'s name must not exceed 255 characters.',
            'isbn.required' => 'An ISBN number is required.',
            'isbn.unique' => 'This ISBN is already registered to another book.',
            'genre.required' => 'Please specify thebook\'s genre.',
            'published_year.required' => 'Please enter the year this book was published.',
            'published_year.integer' => 'The published year must be a valid number.',
            'published_year.min' => 'The published year cannot be earlier than 1000 AD.',
            'published_year.max' => 'The published year cannot be in the future.',
            'status.required' => 'Please select the book\'s current status.',
            'status.in' => 'Status must be: Available, Checked Out, or Archived.',
        ];
    }
}