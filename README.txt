FULL NAME: PEARL KRISTIAN M. GARDOSE
STUDENT ID: 250000000848

STEPS TO RUN MY PROGRAM 

FIRST CONFIGURE the .env file to
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=book_inventory_db
DB_USERNAME=root
DB_PASSWORD=

run the migration by typing the command in the console
php artisan migrate

then start your server by typing the command in the console
php artisan serve   



when i did my program i went and made sure that i created in apps/models a book.php file which stores
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Book extends Model
{
use SoftDeletes;
protected $fillable = [
'title',
'author',
'isbn',
'genre',
'published_year',
'status',
];
protected $casts = [
'published_year' => 'integer',
];
}
which is the logic behind the table

I also implemented the 
Search Functionality — Add a search bar on the index page that filters books by
title or author
(Which can be found on the top right of the program)

I also implemented the
Soft Deletes — Implement soft deletes on the Book model. Add a Trash page at
/books/trashed showing soft-deleted books with a Restore button.

which can be seen in  resources/views/books/trashed.blade.php
which is the logic behind the trash option with a soft and permanent delete page

I also implemented the Custom Validation Messages which I change to suit the user satisfaction better because of the color scheme


My program Implements a simple color scheme as to better influence the user who is in charge of the book inventory system app

I also made sure to create this with only a simple UI