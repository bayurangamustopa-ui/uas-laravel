<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_transaksis', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_code', 50);
            $table->foreignId('book_id')->constrained('books')->cascadeOnUpdate()->restrictOnDelete();
            $table->date('return_date')->nullable();
            $table->unsignedInteger('total_fine')->default(0);
            $table->enum('book_status', ['dipinjam', 'kembali', 'rusak', 'hilang'])->default('dipinjam');
            $table->timestamps();

            $table->foreign('transaction_code')->references('transaction_code')->on('transaksis')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_transaksis');
    }
};
