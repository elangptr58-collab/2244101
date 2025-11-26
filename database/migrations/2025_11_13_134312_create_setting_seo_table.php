<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('setting_seo', function (Blueprint $table) {
            // Kolom 1: id (INT atau UUID)
            $table->id(); // bisa diganti ke UUID jika ingin: $table->uuid('id')->primary();

            // Kolom 2: meta_title
            $table->string('meta_title', 150)
                ->nullable()
                ->comment('Judul halaman untuk SEO');

            // Kolom 3: meta_description
            $table->string('meta_description', 255)
                ->nullable()
                ->comment('Deskripsi halaman untuk SEO');

            // Kolom 4: meta_keywords
            $table->string('meta_keywords', 255)
                ->nullable()
                ->comment('Kata kunci SEO');

            // Kolom 5: robots
            $table->string('robots', 50)
                ->nullable()
                ->comment('Nilai meta robots (index, follow, noindex, dll)');

            // Kolom 6 & 7: created_at dan updated_at
            $table->timestamps(); // created_at & updated_at otomatis
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('setting_seo');
    }
};
