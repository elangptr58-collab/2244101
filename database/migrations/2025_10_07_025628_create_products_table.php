<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi (membuat tabel products)
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('kodebarang', 30)->unique(); // Kode barang unik
            $table->string('namabarang', 150);          // Nama barang
            $table->decimal('harga', 15, 2)->default(0); // Harga barang
            $table->timestamps();                        // created_at & updated_at
        });
    }

    /**
     * Balikkan migrasi (hapus tabel products)
     */
    public function down(): void
    {

    }
};
