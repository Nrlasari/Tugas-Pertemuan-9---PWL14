<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title', 100);
            $table->string('author', 100);
            $table->year('year_publish');
            $table->string('publisher', 100)->nullable();
            $table->string('city', 100)->nullable();
            $table->integer('quantity')->default(1);
            $table->string('cover')->nullable();
            $table->unsignedBigInteger('bookshelf_id')->nullable();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->timestamps();

            $table->foreign('bookshelf_id')->references('id')->on('bookshelves')->onDelete('set null')->onUpdate('cascade');
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('set null')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
