<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('category_blog', function (Blueprint $table) {
            $table->id(); // INT auto increment primary key
            $table->string('name', 100); // Nama kategori
            $table->text('description')->nullable(); // Deskripsi kategori
            $table->boolean('is_active')->default(true); // Status aktif
            $table->timestamps(); // created_at & updated_at otomatis
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('category_blog');
    }
};
