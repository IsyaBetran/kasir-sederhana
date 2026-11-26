<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\TransaksiItem;
use Illuminate\Http\Request;

class KasirController extends Controller
{
    public function index(){
        $produks = Produk::where('stok_produk', '>', 0)->get();
        $keranjang = session('keranjang', []);
        $total = collect($keranjang)->sum(fn($item) => $item['harga_produk'] * $item['jumlah_produk']);

        return view('kasir.index', compact('produks', 'keranjang', 'total'));
    }

    public function tambah(Produk $produk)
    {
        $keranjang = session('keranjang', []);

        if (isset($keranjang[$produk->id])) {
            if ($keranjang[$produk->id]['jumlah_produk'] >= $produk->stok_produk) {
                return back()->with('error', "Stok {$produk->nama_produk} tidak cukup!");
            }
            $keranjang[$produk->id]['jumlah_produk']++;
        } else {
            $keranjang[$produk->id] = [
                'nama_produk' => $produk->nama_produk,
                'harga_produk' => $produk->harga_produk,
                'jumlah_produk' => 1,
            ];
        }

        session(['keranjang' => $keranjang]);
        return back();
    }

    public function hapus($id)
    {
        $keranjang = session('keranjang', []);
        unset($keranjang[$id]);
        session(['keranjang' => $keranjang]);
        return back();
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'bayar' => 'required|integer|min:0',
        ]);

        $keranjang = session('keranjang', []);
        if (empty($keranjang)) {
            return back()->with('error', 'Keranjang masih kosong!');
        }

        $total = collect($keranjang)->sum(fn($i) => $i['harga_produk'] * $i['jumlah_produk']);

        if ($request->bayar < $total) {
            return back()->with('error', 'Uang bayar kurang!');
        }

        // Pakai DB Transaction: kalau ada yang gagal, semua dibatalkan
        $transaksi = \DB::transaction(function () use ($keranjang, $total, $request) {
            $transaksi = Transaksi::create([
                'total_harga' => $total,
                'bayar' => $request->bayar,
                'kembalian' => $request->bayar - $total,
            ]);

            foreach ($keranjang as $produkId => $item) {
                $produk = Produk::find($produkId);
                $produk->decrement('stok_produk', $item['jumlah_produk']);

                TransaksiItem::create([
                    'transaksi_id' => $transaksi->id,
                    'produk_id' => $produkId,
                    'nama_produk' => $item['nama_produk'],
                    'harga_produk' => $item['harga_produk'],
                    'jumlah_produk' => $item['jumlah_produk'],
                    'subtotal_harga' => $item['harga_produk'] * $item['jumlah_produk'],
                ]);
            }

            return $transaksi;
        });

        session()->forget('keranjang');
        return redirect()->route('kasir.struk', $transaksi->id);
    }

    public function struk(Transaksi $transaksi)
    {
        return view('kasir.struk', compact('transaksi'));
    }

    public function riwayat()
    {
        $transaksis = Transaksi::with('items')->latest()->paginate(10);
        return view('kasir.riwayat', compact('transaksis'));
    }
}
