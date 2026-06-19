<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Support\Str;

class OutdoorEquipmentSeeder extends Seeder
{
    public function run()
    {
        $categories = [
            'Tenda & Shelter',
            'Tas Carrier',
            'Perlengkapan Tidur',
            'Alat Masak (Cooking Set)',
            'Aksesoris & Pendukung'
        ];

        foreach ($categories as $catName) {
            Category::create(['name' => $catName, 'slug' => Str::slug($catName)]);
        }

        // 21 Barang yang disesuaikan dengan kategorinya
        $items = [
            // Tenda (ID: 1)
            ['category_id' => 1, 'name' => 'Tenda Dome 2P', 'price_per_day' => 25000, 'stock' => 10],
            ['category_id' => 1, 'name' => 'Tenda Dome 4P', 'price_per_day' => 40000, 'stock' => 8],
            ['category_id' => 1, 'name' => 'Tenda Tunnel 4P', 'price_per_day' => 50000, 'stock' => 5],
            ['category_id' => 1, 'name' => 'Flysheet 3x3m', 'price_per_day' => 10000, 'stock' => 15],
            
            // Tas Carrier (ID: 2)
            ['category_id' => 2, 'name' => 'Carrier 40L', 'price_per_day' => 20000, 'stock' => 5],
            ['category_id' => 2, 'name' => 'Carrier 60L', 'price_per_day' => 30000, 'stock' => 10],
            ['category_id' => 2, 'name' => 'Carrier 80L', 'price_per_day' => 40000, 'stock' => 4],
            ['category_id' => 2, 'name' => 'Daypack 20L', 'price_per_day' => 15000, 'stock' => 8],
            
            // Perlengkapan Tidur (ID: 3)
            ['category_id' => 3, 'name' => 'Sleeping Bag Polar', 'price_per_day' => 10000, 'stock' => 20],
            ['category_id' => 3, 'name' => 'Sleeping Bag Dacron', 'price_per_day' => 15000, 'stock' => 15],
            ['category_id' => 3, 'name' => 'Matras Spons', 'price_per_day' => 5000, 'stock' => 25],
            ['category_id' => 3, 'name' => 'Matras Foil', 'price_per_day' => 8000, 'stock' => 10],
            ['category_id' => 3, 'name' => 'Bantal Tiup', 'price_per_day' => 5000, 'stock' => 10],
            
            // Alat Masak (ID: 4)
            ['category_id' => 4, 'name' => 'Nesting Susun 3', 'price_per_day' => 15000, 'stock' => 10],
            ['category_id' => 4, 'name' => 'Kompor Portable Mawar', 'price_per_day' => 10000, 'stock' => 12],
            ['category_id' => 4, 'name' => 'Kompor Kotak Mini', 'price_per_day' => 12000, 'stock' => 8],
            ['category_id' => 4, 'name' => 'Gas Kaleng (Beli Putus)', 'price_per_day' => 20000, 'stock' => 50],
            
            // Aksesoris (ID: 5)
            ['category_id' => 5, 'name' => 'Headlamp', 'price_per_day' => 10000, 'stock' => 15],
            ['category_id' => 5, 'name' => 'Senter Tangan', 'price_per_day' => 8000, 'stock' => 10],
            ['category_id' => 5, 'name' => 'Trekking Pole', 'price_per_day' => 10000, 'stock' => 12],
            ['category_id' => 5, 'name' => 'Jas Hujan Ponco', 'price_per_day' => 10000, 'stock' => 20],
        ];

        foreach ($items as $item) {
            Item::create(array_merge($item, ['description' => 'Alat ' . $item['name'] . ' berkualitas siap pakai.']));
        }
    }
}
