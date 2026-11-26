<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = ['judul', 'penulis', 'penerbit', 'tahun_terbit', 'stok', 'cover_path', 'cover_name'];

    // lokasi file di server tidak dikirim ke client
    protected $hidden = ['cover_path'];

    // tambahkan field cover_url di setiap respons JSON
    protected $appends = ['cover_url'];

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    // URL untuk membuka cover, null jika tidak ada cover
    protected function coverUrl(): Attribute
    {
        return Attribute::get(
            fn (): ?string => $this->cover_path
                ? url("/api/books/{$this->id}/cover")
                : null
        );
    }
}