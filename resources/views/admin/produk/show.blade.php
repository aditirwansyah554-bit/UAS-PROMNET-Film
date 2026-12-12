@extends('layouts.admin')

@section('title', 'Detail Produk - ' . $produk->judul)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Detail Produk / Film</h3>
    <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="card">
    <div class="row g-0">
        <div class="col-md-4">
            @if ($produk->gambar)
                <img src="{{ asset('storage/' . $produk->gambar) }}" class="img-fluid rounded-start w-100" style="max-height: 380px; object-fit: cover;">
            @else
                <div class="bg-secondary text-white d-flex align-items-center justify-content-center h-100" style="min-height: 280px;">
                    No Image
                </div>
            @endif
        </div>
        <div class="col-md-8">
            <div class="card-body">
                <span class="badge bg-info text-dark mb-2">{{ $produk->kategori->nama_kategori }}</span>
                <h4>{{ $produk->judul }}</h4>
                <p class="fs-5 fw-bold text-primary mb-2">Rp {{ number_format($produk->harga, 0, ',', '.') }}</p>
                <p class="mb-2"><strong>Stok:</strong> {{ $produk->stok }} unit</p>
                <p class="mb-3"><strong>Deskripsi:</strong><br>{{ $produk->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
                <a href="{{ route('admin.produk.edit', $produk) }}" class="btn btn-warning btn-sm">Edit Produk</a>
            </div>
        </div>
    </div>
</div>
@endsection