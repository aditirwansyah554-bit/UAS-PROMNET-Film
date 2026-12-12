@extends('layouts.admin')

@section('title', 'Detail Penjualan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Detail Transaksi: {{ $transaksi->kode_transaksi }}</h3>
    <a href="{{ route('admin.penjualan.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="card mb-3">
    <div class="card-body">
        <p class="mb-1"><strong>Nama Pembeli:</strong> {{ $transaksi->user->name }} ({{ $transaksi->user->email }})</p>
        <p class="mb-1"><strong>Tanggal Transaksi:</strong> {{ $transaksi->created_at->format('d M Y H:i') }}</p>
        <p class="mb-0"><strong>Total Pembayaran:</strong> Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</p>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Judul Produk / Film</th>
                    <th>Harga Satuan</th>
                    <th>Jumlah Beli</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transaksi->details as $detail)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $detail->produk->judul }}</td>
                    <td>Rp {{ number_format($detail->produk->harga, 0, ',', '.') }}</td>
                    <td>{{ $detail->jumlah }}</td>
                    <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection