@extends('layouts.app')

@section('content')
<div class="card mx-auto" style="max-width: 400px">
    <div class="card-body">
        <h5 class="text-center">Koperasi Merah Putih</h5>
        <p class="text-center text-muted small">Struk #{{ $transaksi->id }} — {{ $transaksi->created_at }}</p>
        <hr>
        @foreach($transaksi->items as $item)
        <div class="d-flex justify-content-between">
            <span>{{ $item->nama_produk }} * {{ $item->jumlah_produk }}</span>
            <span>Rp{{ number_format($item->subtotal_harga) }}</span>
        </div>
        @endforeach
        <hr>
        <div class="d-flex justify-content-between"><b>Total</b><b>Rp{{ number_format($transaksi->total_harga) }}</b></div>
        <div class="d-flex justify-content-between"><span>Bayar</span><span>Rp{{ number_format($transaksi->bayar) }}</span></div>
        <div class="d-flex justify-content-between"><span>Kembalian</span><span>Rp{{ number_format($transaksi->kembalian) }}</span></div>
        <a href="{{ route('kasir.index') }}" class="btn btn-danger w-100 mt-3">Transaksi Baru</a>
    </div>
</div>
@endsection