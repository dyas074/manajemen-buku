<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Buku extends Model
{
    protected $guarded = [];

    // Relasi ke tabel kategoris
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    // Relasi ke tabel penerbits
    public function penerbit(): BelongsTo
    {
        return $this->belongsTo(Penerbit::class);
    }
}
