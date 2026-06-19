<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Web_Layanan extends Model
{
    use HasFactory;

    protected $table = 'web_layanan';
    protected $fillable = [
        'judul', 'slug', 'konten', 'gambar'
    ];
}
