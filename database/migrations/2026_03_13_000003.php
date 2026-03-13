<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
public function up(): void
{ Schema::create('books', function (Blueprint $table) {
$table->id();
$table->string('title');
$table->string('author');
$table->string('isbn')->unique();
$table->string('genre');
$table->integer('published_year');
$table->enum('status', [
'available',
'checked_out',
'archived',
])->default('available');
$table->timestamps();
$table->softDeletes();
});
}
public function down(): void
{ Schema::dropIfExists('books');
}
};