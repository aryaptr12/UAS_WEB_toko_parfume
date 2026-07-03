<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Produk extends Model
{
    protected $fillable = [
        'kode', 'nama', 'kategori_id', 'merk', 'deskripsi', 'jenis', 'ukuran_ml', 'gambar',
        'harga_beli', 'harga_jual', 'diskon', 'stok',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    protected function hargaFinal(): Attribute
    {
        return Attribute::get(function () {
            if ($this->diskon > 0) {
                return $this->harga_jual - ($this->harga_jual * $this->diskon / 100);
            }

            return $this->harga_jual;
        });
    }

    protected function gambarUrl(): Attribute
    {
        return Attribute::get(fn () => $this->gambar
            ?: 'https://images.unsplash.com/photo-1541643600914-78b084683601?w=600&q=80');
    }

    public function scopeTersedia($query)
    {
        return $query->where('stok', '>', 0);
    }
}
