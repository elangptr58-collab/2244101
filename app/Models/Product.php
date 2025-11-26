<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;
    protected $fillable = [
        'kodebarang',
        'namabarang',
        'harga',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
    ];

     // Pastikan kodebarang tersimpan UPPERCASE & rapi
    public function setKodebarangAttribute($value): void
    {
        $this->attributes['kodebarang'] = strtoupper(trim($value));
    }
}
