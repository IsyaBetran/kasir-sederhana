@extends('layouts.app')

@section('content')
<div class="row">
    <!-- Kiri: daftar produk -->
    <div class="col-md-8">
        <h5 class="mb-3">Produk</h5>
        <div class="row g-2">
            @foreach($produks as $produk)
            <div class="col-6 col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h6 class="card-title">{{ $produk->nama_produk }}</h6>
                        <p class="text-danger fw-bold mb-1">Rp{{ number_format($produk->harga_produk) }}</p>
                        <p class="text-muted small mb-2">Stok: {{ $produk->stok_produk }}</p>
                        <form action="{{ route('kasir.tambah', $produk->id) }}" method="POST">
                            @csrf
                            <button class="btn btn-danger btn-sm w-100">+ Tambah</button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Kanan: keranjang -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-danger text-white">Keranjang</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    @foreach($keranjang as $id => $item)
                    <tr>
                        <td>{{ $item['nama_produk'] }}<br>
                            <small>Rp{{ number_format($item['harga_produk']) }} * {{ $item['jumlah_produk'] }}</small>
                        </td>
                        <td class="text-end align-middle">Rp{{ number_format($item['harga_produk'] * $item['jumlah_produk']) }}</td>
                        <td class="align-middle">
                            <form action="{{ route('kasir.hapus', $id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">✕</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </table>
            </div>
            <div class="card-footer">
                <h5>Total: <span class="text-danger">Rp{{ number_format($total) }}</span></h5>
                <form action="{{ route('kasir.checkout') }}" method="POST" class="mt-2">
                    @csrf
                    <input type="number" name="bayar" class="form-control mb-2"
                           placeholder="Uang bayar" min="{{ $total }}">
                    <button class="btn btn-danger w-100" @if(empty($keranjang)) disabled @endif>
                        Bayar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection