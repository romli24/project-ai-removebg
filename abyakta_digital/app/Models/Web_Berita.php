<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Web_Berita extends Model
{
    use HasFactory;

    protected $table = 'web_berita';
    protected $fillable = [
        'user_id', 'kategori_id', 'judul', 'slug', 'konten',
        'gambar', 'status', 'views', 'published_date'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function kategori()
    {
        return $this->belongsTo(Web_Kategori::class, 'kategori_id');
    }
}
