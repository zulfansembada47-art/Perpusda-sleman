<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['judul', 'harga', 'deskripsi', 'gambar_cover', 'genre_id'])]
class Buku extends Model
{
    use HasFactory;
    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }

    protected function coverUrl(): Attribute
    {
        return Attribute::get(
            fn () => filled($this->gambar_cover) ? asset('storage/'.$this->gambar_cover) : null
        );
    }

    
}
