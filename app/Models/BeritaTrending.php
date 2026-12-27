<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BeritaTrending extends Model
{
    protected $table = 'berita_trending';
    protected $primaryKey = 'id_berita';
    public $timestamps = false;

    protected $fillable = [
        'judul',
        'gambar_url',
        'link_tujuan',
        'views',
    ];

    protected function casts(): array
    {
        return [
            'views' => 'integer',
        ];
    }
}
