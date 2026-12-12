@extends('layouts.user')

@section('title', 'Katalog Film & Anime')

@section('content')
<div class="p-4 mb-4 bg-dark text-white rounded-3">
    <h2>Koleksi Film & Anime Terbaik</h2>
    <p class="mb-0">Temukan Berbagai Film dan Anime Favoritmu di Sini.</p>
</div>

<!-- Form Pencarian & Filter Kategori -->
<form action="{{ route('home') }}" method="GET" class="row g-2 mb-4">
    <div class="col-md-5">
        <input type="text" name="q" class="form-control" placeholder="Cari judul film atau anime..." value="{{ request('q') }}">
    </div>
    <div class="col-md-4">
        <select name="kategori" class="form-select">
            <option value="">-- Semua Kategori --</option>
            @foreach ($kategoris as $kat)
                <option value="{{ $kat->id }}" {{ request('kategori') == $kat->id ? 'selected' : '' }}>
                    {{ $kat->nama_kategori }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-primary">Filter / Cari</button>
        @if(request('q') || request('kategori'))
            <a href="{{ route('home') }}" class="btn btn-outline-secondary">Reset</a>
        @endif
    </div>
</form>

<!-- Grid Card Produk (contohnya di Bootstrap 5) -->
<div class="row g-4">
    @forelse ($produks as $produk)
    <div class="col-md-3">
        <div class="card h-100 shadow-sm">
            @if ($produk->gambar)
                <img src="{{ asset('storage/' . $produk->gambar) }}" class="card-img-top" style="height: 220px; object-fit: cover;">
            @else
                <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 220px;">
                    No Image
                </div>
            @endif
            <div class="card-body d-flex flex-column">
                <span class="badge bg-info text-dark mb-2 align-self-start">{{ $produk->kategori->nama_kategori }}</span>
                <h5 class="card-title">{{ $produk->judul }}</h5>
                <p class="fw-bold text-primary mb-1">Rp {{ number_format($produk->harga, 0, ',', '.') }}</p>
                <p class="small text-muted mb-3">Stok tersedia: <strong>{{ $produk->stok }}</strong></p>

                <div class="mt-auto d-grid gap-2">
                    <a href="{{ route('produk.detail', $produk) }}" class="btn btn-outline-dark btn-sm">Detail</a>
                    @if ($produk->stok > 0)
                        <form action="{{ route('keranjang.tambah', $produk) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-sm w-100">+ Keranjang</button>
                        </form>
                    @else
                        <button class="btn btn-secondary btn-sm" disabled>Stok Habis</button>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5">
        <p class="text-muted">Belum ada produk yang tersedia.</p>
    </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $produks->links() }}
</div>
@endsection