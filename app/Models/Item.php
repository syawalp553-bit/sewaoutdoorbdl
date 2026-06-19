<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Tambahkan relasi ini: "Barang ini milik satu kategori"
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}