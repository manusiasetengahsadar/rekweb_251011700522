<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'products'   => Product::count(),
            'mahasiswa'  => Mahasiswa::count(),
            'stock'      => (int) Product::sum('stock'),
            'low_stock'  => Product::where('stock', '<=', 2)->count(),
        ];

        $latestProducts  = Product::latest('id')->take(5)->get();
        $latestMahasiswa = Mahasiswa::latest('id')->take(5)->get();

        return view('dashboard', compact('stats', 'latestProducts', 'latestMahasiswa'));
    }
}
