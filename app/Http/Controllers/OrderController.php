<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;

class OrderController extends Controller
{
    // Menampilkan halaman detail & form sewa
    public function showForm($id)
    {
        // Cari barang berdasarkan ID, kalau tidak ada tampilkan error 404
        $item = Item::findOrFail($id); 
        return view('sewa', compact('item'));
    }

    // Memproses pesanan masuk
    public function prosesOrder(Request $request, $id)
    {
        $item = Item::findOrFail($id);
        
        // Di sini nantinya kamu bisa menyimpan data ke tabel 'orders' di database.
        // Untuk sekarang, kita buat simulasi pesanan berhasil.
        
        return redirect('/')->with('success', 'Hore! Berhasil memesan ' . $item->name . '. Silakan ambil di toko kami.');
    }
}