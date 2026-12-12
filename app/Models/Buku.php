<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['judul', 'harga', 'deskripsi', 'gambar_cover', 'genre_id'])]
class Buku extends Model
{
    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }

    /**
     * URL publik cover, atau null jika buku belum memiliki cover.
     */
    protected function coverUrl(): Attribute
    {
        return Attribute::get(
            fn () => filled($this->gambar_cover) ? asset('storage/'.$this->gambar_cover) : null
        );
    }
}
