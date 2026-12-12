@extends('layouts.user')

@section('title', '403 - Akses Ditolak')

@section('content')
<div class="text-center py-5">
    <h1 class="display-1 fw-bold text-danger">403</h1>
    <h3 class="mb-3">Akses Ditolak</h3>
    <p class="mb-4">{{ $exception->getMessage() ?: 'Anda tidak memiliki izin mengakses halaman ini.' }}</p>
    <a href="{{ route('home') }}" class="btn btn-primary">Kembali ke Beranda</a>
</div>
@endsection