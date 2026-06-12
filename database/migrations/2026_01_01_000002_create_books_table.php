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
            $table->foreignId('category_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->string('title', 150);
            $table->string('publication_type', 100);
            $table->string('media', 100);
            $table->string('author', 100);
            $table->string('publisher', 100);
            $table->year('year');
            $table->string('rack_location', 50)->nullable();
            $table->string('edition', 50)->nullable();
            $table->unsignedInteger('stock')->default(0);
            $table->enum('status', ['tersedia', 'dipinjam', 'rusak', 'hilang'])->default('tersedia');
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
