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