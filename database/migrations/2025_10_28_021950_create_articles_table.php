<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('excerpt')->nullable();
            $table->longText('content')->nullable(); // simpan HTML dari RichEditor
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->string('featured_image')->nullable();
            $table->softDeletes(); // untuk fitur hapus sementara (soft delete)
            $table->timestamps(); // kolom created_at & updated_at otomatis
        });
    }

    /**
     * Batalkan migration.
     */
    public function down(): void
    {

    }
};
