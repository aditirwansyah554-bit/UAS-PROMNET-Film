@extends('layouts.user')

@section('title', 'Keranjang Belanja')

@section('content')
<h3 class="mb-3">Keranjang Belanja Saya</h3>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Produk / Film</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->produk->judul }}</td>
                    <td>Rp {{ number_format($item->produk->harga, 0, ',', '.') }}</td>
                    <td>{{ $item->jumlah }}</td>
                    <td>Rp {{ number_format($item->produk->harga * $item->jumlah, 0, ',', '.') }}</td>
                    <td>
                        <form action="{{ route('keranjang.hapus', $item) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Keranjang belanja masih kosong.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        @if ($items->isNotEmpty())
            <div class="d-flex justify-content-between align-items-center mt-3">
                <h5>Total Pembayaran: <strong class="text-primary">Rp {{ number_format($totalHarga, 0, ',', '.') }}</strong></h5>
                <form action="{{ route('checkout') }}" method="POST" onsubmit="return confirm('Lanjutkan proses checkout?')">
                    @csrf
                    <button type="submit" class="btn btn-success btn-lg">Checkout Sekarang</button>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection