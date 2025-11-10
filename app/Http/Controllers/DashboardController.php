<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Pembeli;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
   public function index()
{
    $totalBuku = Buku::count();
    $totalStok = Buku::sum('stok');
    $totalPembeli = Pembeli::count();
    $totalTransaksi = Transaksi::count();
    $totalPendapatan = Transaksi::sum('total_harga');

    $bukuTerbaru = Buku::latest()->take(5)->get();
    $transaksiTerbaru = Transaksi::latest()->take(5)->get();
    $stokHabis = Buku::where('stok', '<=', 5)->get();

    return view('home.dashboard', compact(
        'totalBuku',
        'totalStok',
        'totalPembeli',
        'totalTransaksi',
        'totalPendapatan',
        'bukuTerbaru',
        'transaksiTerbaru',
        'stokHabis'
    ));
}

    }

