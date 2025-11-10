<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\User;
use App\Models\Pembeli;
use App\Models\Buku;
use App\Models\Diskon;
use App\Models\Jenis;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{

    public function index()
    {
        $transaksi = Transaksi::with(['pembeli', 'kasir'])->get();

        return view('home.transaksi.index', compact('transaksi'));
    }


    public function showDetail($id)
    {
        $transaksi = Transaksi::with([
            'pembeli',
            'kasir',
            'detailTransaksi.buku',
            'detailTransaksi.diskon'
        ])->findOrFail($id);

        return view('home.transaksi.detail', compact('transaksi'));
    }


    public function create()
    {
        $pembelis = Pembeli::all();
        $users = User::all();
        $bukus = Buku::all();
        $diskons = Diskon::all();
        $jenis = Jenis::all();

        return view('home.transaksi.create', compact('pembelis', 'users', 'bukus', 'diskons', 'jenis'));
    }


    public function cetakStruk($id)
    {
        $transaksi = Transaksi::with(['pembeli', 'kasir', 'detailTransaksi.buku', 'detailTransaksi.diskon'])
            ->findOrFail($id);

        return view('home.transaksi.cetak', compact('transaksi'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'id_pembeli' => 'required',
            'id_kasir' => 'required',
            'id_buku' => 'required|array',
            'id_buku.*' => 'exists:bukus,id',
            'jumlah' => 'required|array',
            'jumlah.*' => 'integer|min:1',
            'id_diskon' => 'nullable|array',
            'id_diskon.*' => 'nullable|exists:diskons,id',
            'metode_pembayaran' => 'required|string',
            'uang_diterima' => 'nullable|numeric|min:0',
        ]);


        DB::beginTransaction();

        try {
            $totalHarga = 0;

            $transaksi = Transaksi::create([
                'id_pembeli' => $request->id_pembeli,
                'id_kasir' => $request->id_kasir,
                'tanggal_transaksi' => now(),
                'total_harga' => 0,
                'metode_pembayaran' => $request->metode_pembayaran,
                'uang_diterima' => $request->uang_diterima ?? null,
                'uang_kembalian' => null,
            ]);


            foreach ($request->id_buku as $index => $idBuku) {
                $buku = Buku::findOrFail($idBuku);
                $jumlah = $request->jumlah[$index];
                $diskonId = $request->id_diskon[$index] ?? null;

                if ($buku->stok < $jumlah) {
                    throw new \Exception("Stok buku '{$buku->judul_buku}' tidak mencukupi. Sisa stok: {$buku->stok}");
                }

                $diskonPersen = 0;
                if (!empty($diskonId)) {
                    $diskon = Diskon::find($diskonId);
                    if ($diskon) {
                        $diskonPersen = $diskon->persentase ?? 0;
                    }
                }

                $hargaAsli = $buku->harga * $jumlah;
                $potongan = $hargaAsli * ($diskonPersen / 100);
                $subtotal = $hargaAsli - $potongan;

                $totalHarga += $subtotal;

                DetailTransaksi::create([
                    'id_transaksi' => $transaksi->id,
                    'id_buku' => $buku->id,
                    'jumlah' => $jumlah,
                    'subtotal' => $subtotal,
                    'id_diskon' => $diskonId,
                ]);

                $buku->decrement('stok', $jumlah);
            }

            $uangDiterima = $request->uang_diterima ?? 0;
            if ($uangDiterima < $totalHarga) {
                throw new \Exception("Uang yang diterima kurang! Total: Rp" . number_format($totalHarga, 0, ',', '.') . ", Uang diterima: Rp" . number_format($uangDiterima, 0, ',', '.'));
            }
            $uangKembalian = $uangDiterima - $totalHarga;

            $transaksi->update([
                'total_harga' => $totalHarga,
                'uang_diterima' => $uangDiterima,
                'uang_kembalian' => $uangKembalian,
            ]);



            DB::commit();

            return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil disimpan dan stok buku diperbarui!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Transaksi gagal: ' . $e->getMessage());
        }
    }

}
