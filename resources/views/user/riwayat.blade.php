@extends('layouts.user')

@section('title', 'Riwayat Pesanan')

@section('content')
<h3 class="mb-3">Riwayat Pesanan Saya</h3>

@forelse ($transaksis as $trx)
<div class="card mb-3 shadow-sm">
    <div class="card-header d-flex justify-content-between">
        <span><strong>Kode: {{ $trx->kode_transaksi }}</strong> ({{ $trx->created_at->format('d M Y H:i') }})</span>
        <span class="badge bg-success">{{ $trx->status }}</span>
    </div>
    <div class="card-body">
        <ul class="mb-2">
            @foreach ($trx->details as $detail)
                <li>{{ $detail->produk->judul }} ({{ $detail->jumlah }}x) - Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</li>
            @endforeach
        </ul>
        <strong>Total Bayar: Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</strong>
    </div>
</div>
@empty
<div class="alert alert-info">Kamu belum memiliki riwayat transaksi.</div>
@endforelse
@endsection