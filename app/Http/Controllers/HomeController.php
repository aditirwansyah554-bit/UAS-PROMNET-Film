<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        $produks = Produk::with('kategori')
            ->when($request->q, fn ($q, $cari) => $q->where('judul', 'like', "%{$cari}%"))
            ->when($request->kategori, fn ($q, $kat) => $q->where('kategori_id', $kat))
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('user.home', compact('produks', 'kategoris'));
    }

    public function detail(Produk $produk)
    {
        return view('user.detail', compact('produk'));
    }
}