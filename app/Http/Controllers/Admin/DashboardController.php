<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Produk::count();
        $totalKategori = Kategori::count();
        $totalTransaksi = Transaksi::count();
        $totalPendapatan = Transaksi::sum('total_harga');

        return view('admin.dashboard', compact('totalProduk', 'totalKategori', 'totalTransaksi', 'totalPendapatan'));
    }

    public function pengguna()
    {
        $users = User::orderBy('created_at', 'desc')->get();
        return view('admin.pengguna.index', compact('users'));
    }
}
