@extends('layouts.admin')

@section('title', 'Data Produk / Film')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Produk / Film</h3>
    <a href="{{ route('admin.produk.create') }}" class="btn btn-primary">+ Tambah Produk</a>
</div>

<div class="card">
    <div class="card-body">
        <!-- Form Pencarian (Sesuai Modul Pertemuan 12 Slide 10) -->
        <form action="{{ route('admin.produk.index') }}" method="GET" class="row g-2 mb-3">
            <div class="col-md-4">
                <input type="text" name="q" class="form-control" placeholder="Cari judul produk/film..." value="{{ request('q') }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-secondary">Cari</button>
                @if(request('q'))
                    <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>

        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Cover</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($produks as $produk)
                <tr>
                    <td>{{ $produks->firstItem() + $loop->index }}</td>
                    <td>
                        @if ($produk->gambar)
                            <img src="{{ asset('storage/' . $produk->gambar) }}" width="60" class="rounded">
                        @else
                            <span class="text-muted small">No Image</span>
                        @endif
                    </td>
                    <td>{{ $produk->judul }}</td>
                    <td>{{ $produk->kategori->nama_kategori }}</td>
                    <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge {{ $produk->stok > 0 ? 'bg-success' : 'bg-danger' }}">
                            {{ $produk->stok }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.produk.edit', $produk) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('admin.produk.destroy', $produk) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada data produk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Tombol Pagination Bootstrap 5 -->
        {{ $produks->links() }}
    </div>
</div>
@endsection