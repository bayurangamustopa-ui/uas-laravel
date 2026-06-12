<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kebijakans', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('max_borrow_days')->default(7);
            $table->unsignedInteger('max_books')->default(3);
            $table->unsignedInteger('fine_per_day')->default(1000);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kebijakans');
    }
};
