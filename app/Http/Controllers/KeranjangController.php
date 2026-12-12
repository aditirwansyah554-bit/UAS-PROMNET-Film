<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaksi;
use App\Models\Keranjang;
use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class KeranjangController extends Controller
{
    public function index()
    {
        $items = Keranjang::with('produk')
            ->where('user_id', Auth::id())
            ->get();

        $totalHarga = $items->sum(fn ($item) => $item->produk->harga * $item->jumlah);

        return view('user.keranjang', compact('items', 'totalHarga'));
    }

    public function tambah(Request $request, Produk $produk)
    {
        $request->validate([
            'jumlah' => 'nullable|integer|min:1',
        ]);

        $jumlah = $request->jumlah ?? 1;

        if ($produk->stok < $jumlah) {
            return back()->with('error', 'Stok produk tidak mencukupi.');
        }

        $keranjang = Keranjang::where('user_id', Auth::id())
            ->where('produk_id', $produk->id)
            ->first();

        if ($keranjang) {
            if ($produk->stok < ($keranjang->jumlah + $jumlah)) {
                return back()->with('error', 'Jumlah di keranjang melebihi sisa stok.');
            }
            $keranjang->increment('jumlah', $jumlah);
        } else {
            Keranjang::create([
                'user_id'   => Auth::id(),
                'produk_id' => $produk->id,
                'jumlah'    => $jumlah,
            ]);
        }

        return redirect()->route('keranjang.index')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function hapus(Keranjang $keranjang)
    {
        if ($keranjang->user_id !== Auth::id()) {
            abort(403);
        }

        $keranjang->delete();

        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    public function checkout()
    {
        $items = Keranjang::with('produk')
            ->where('user_id', Auth::id())
            ->get();

        if ($items->isEmpty()) {
            return back()->with('error', 'Keranjang belanja masih kosong.');
        }

        DB::transaction(function () use ($items) {
            $totalHarga = $items->sum(fn ($item) => $item->produk->harga * $item->jumlah);

            $transaksi = Transaksi::create([
                'user_id'        => Auth::id(),
                'kode_transaksi' => 'TRX-' . strtoupper(Str::random(8)),
                'total_harga'    => $totalHarga,
                'status'         => 'Selesai',
            ]);

            foreach ($items as $item) {
                if ($item->produk->stok < $item->jumlah) {
                    abort(400, 'Stok ' . $item->produk->judul . ' tidak mencukupi.');
                }

                DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'produk_id'    => $item->produk_id,
                    'jumlah'       => $item->jumlah,
                    'subtotal'     => $item->produk->harga * $item->jumlah,
                ]);

                // Syarat UAS: stok produk di database berkurang saat checkout
                $item->produk->decrement('stok', $item->jumlah);
            }

            Keranjang::where('user_id', Auth::id())->delete();
        });

        return redirect()->route('pesanan.riwayat')
            ->with('success', 'Checkout berhasil! Stok produk telah diperbarui.');
    }

    public function riwayat()
    {
        $transaksis = Transaksi::with('details.produk')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.riwayat', compact('transaksis'));
    }
}
