@extends('layouts.user')

@section('title', $produk->judul)

@section('content')
<a href="{{ route('home') }}" class="btn btn-secondary btn-sm mb-3">&larr; Kembali ke Katalog</a>

<div class="card shadow-sm">
    <div class="row g-0">
        <div class="col-md-4">
            @if ($produk->gambar)
                <img src="{{ asset('storage/' . $produk->gambar) }}" class="img-fluid rounded-start w-100" style="max-height: 400px; object-fit: cover;">
            @else
                <div class="bg-secondary text-white d-flex align-items-center justify-content-center h-100" style="min-height: 300px;">
                    No Image
                </div>
            @endif
        </div>
        <div class="col-md-8">
            <div class="card-body">
                <span class="badge bg-info text-dark mb-2">{{ $produk->kategori->nama_kategori }}</span>
                <h3>{{ $produk->judul }}</h3>
                <h4 class="text-primary fw-bold my-3">Rp {{ number_format($produk->harga, 0, ',', '.') }}</h4>
                <p><strong>Sisa Stok:</strong> {{ $produk->stok }} unit</p>
                <p>{{ $produk->deskripsi ?: 'Tidak ada deskripsi tambahan.' }}</p>

                @if ($produk->stok > 0)
                    <form action="{{ route('keranjang.tambah', $produk) }}" method="POST" class="row g-2 align-items-center mt-4">
                        @csrf
                        <div class="col-auto">
                            <input type="number" name="jumlah" value="1" min="1" max="{{ $produk->stok }}" class="form-control" style="width: 90px;">
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-primary">+ Tambah ke Keranjang</button>
                        </div>
                    </form>
                @else
                    <button class="btn btn-secondary mt-3" disabled>Stok Habis</button>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection