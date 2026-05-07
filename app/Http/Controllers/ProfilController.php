<?php

namespace App\Http\Controllers;

use App\Models\Produk; // Import Model Produk
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function cekProduk()
    {
        // Mengambil semua data produk (Eloquent ORM)
        $semuaProduk = Produk::all(); 
        
        return view('produk_view', ['data' => $semuaProduk]);
    }
}