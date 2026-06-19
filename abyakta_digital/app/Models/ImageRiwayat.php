<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImageRiwayat extends Model
{

    protected $table = 'image_riwayat';
    protected $fillable = [

        'user_id',
        'original_name',
        'original_image',
        'result_name',
        'method'
    ];
}
