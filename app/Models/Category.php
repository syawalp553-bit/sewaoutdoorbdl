<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // Pastikan field ini ada agar seeder tidak error
    protected $guarded = []; 

    // Tambahkan relasi ini: "Satu kategori memiliki banyak barang"
    public function items()
    {
        return $this->hasMany(Item::class);
    }
}
