@extends('layouts.main')

@section('content')
<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4>Detail Transaksi</h4>

        </div>
        <div class="card-body">
            <h5>ID Transaksi: {{ $transaksi->id }}</h5>
            <p><strong>Pembeli:</strong> {{ $transaksi->pembeli->nama_pembeli ?? '-' }}</p>
            <p><strong>Kasir:</strong> {{ $transaksi->kasir->name ?? '-' }}</p>
            <p><strong>Tanggal Transaksi:</strong> {{ $transaksi->tanggal_transaksi }}</p>
            <p><strong>Total Harga: </strong> Rp{{ number_format($transaksi->total_harga, 0, ',', '.') }}</p>
            <p><strong>Metode Pembayaran:</strong> {{ $transaksi->metode_pembayaran }}</p>
            <p><strong>Uang Diterima:</strong> Rp{{ number_format($transaksi->uang_diterima ?? 0, 0, ',', '.') }}</p>
            <p><strong>Uang Kembalian:</strong> Rp{{ number_format($transaksi->uang_kembalian ?? 0, 0, ',', '.') }}</p>

            <hr>
            <h5>Detail Item:</h5>
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Judul Buku</th>
                        <th>Jumlah</th>
                        <th>Diskon</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
    @foreach ($transaksi->detailTransaksi as $detail)
        <tr>
            <td>{{ $detail->buku->judul_buku ?? '-' }}</td>
            <td>{{ $detail->jumlah }}</td>
            <td>{{ $detail->diskon->nama_diskon ?? '-' }} ({{ $detail->diskon->persentase ?? 0 }}%)</td>
            <td>Rp{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
        </tr>
    @endforeach
</tbody>

            </table>
            <a href="{{ route('transaksi.cetak', $transaksi->id) }}" class="btn btn-primary mt-3" target="_blank">Cetak Struk</a>

            <a href="{{ route('transaksi.index') }}" class="btn btn-secondary mt-3">Kembali</a>
        </div>
    </div>
</div>
@endsection
 











