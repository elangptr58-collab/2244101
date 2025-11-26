<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('banners', function (Blueprint $table) {
            $table->id(); // kolom id, primary key, auto increment
            $table->string('title', 150); // judul banner, wajib
            $table->string('subtitle', 255)->nullable(); // subjudul/tagline, opsional
            $table->string('image_url', 255)->nullable(); // URL gambar banner, opsional
            $table->string('link_url', 255)->nullable(); // tautan ke halaman tujuan, opsional
            $table->enum('position', ['top', 'sidebar', 'footer', 'popup'])->nullable(); // lokasi banner, opsional
            $table->integer('order_index')->default(0); // urutan tampil, default 0
            $table->boolean('is_active')->default(true); // status aktif, default true
            $table->dateTime('start_date')->nullable(); // jadwal mulai tampil, opsional
            $table->dateTime('end_date')->nullable(); // jadwal selesai tampil, opsional
            $table->timestamps(); // created_at dan updated_at otomatis
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
