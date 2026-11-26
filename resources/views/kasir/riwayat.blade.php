@extends('layouts.app')

@section('content')
<h5 class="mb-3">Riwayat Penjualan</h5>
<table class="table table-striped bg-white">
    <thead><tr><th>#</th><th>Waktu</th><th>Total</th><th>Detail</th></tr></thead>
    <tbody>
    @foreach($transaksis as $transaksi)
    <tr>
        <td>{{ $transaksi->id }}</td>
        <td>{{ $transaksi->created_at }}</td>
        <td>Rp{{ number_format($transaksi->total_harga) }}</td>
        <td>
            @foreach($transaksi->items as $item)
                {{ $item->nama_produk }} × {{ $item->jumlah_produk }}{{ !$loop->last ? ',' : '' }}
            @endforeach
        </td>
    </tr>
    @endforeach
    </tbody>
</table>
{{ $transaksis->links() }}
@endsection