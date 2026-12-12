@extends('layouts.admin')

@section('title', 'Daftar Penjualan')

@section('content')
<h3 class="mb-3">Daftar Transaksi Penjualan</h3>
<div class="card">
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Kode Transaksi</th>
                    <th>Pembeli</th>
                    <th>Total Harga</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transaksis as $trx)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><strong>{{ $trx->kode_transaksi }}</strong></td>
                    <td>{{ $trx->user->name }}</td>
                    <td>Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                    <td>{{ $trx->created_at->format('d M Y H:i') }}</td>
                    <td><span class="badge bg-success">{{ $trx->status }}</span></td>
                    <td>
                        <a href="{{ route('admin.penjualan.show', $trx) }}" class="btn btn-info btn-sm text-white">Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada transaksi penjualan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection