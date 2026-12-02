<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'nama_produk',
        'pembuat',
        'deskripsi',
        'link_itch',
        'link_github',
        'gambar',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}