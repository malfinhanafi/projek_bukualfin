{{-- resources/views/transaksi/cetak.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Struk</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            line-height: 1.5;
            margin: 20px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #000;
        }
        th, td {
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
        .right-align {
            text-align: right;
        }
        .total {
            font-weight: bold;
            font-size: 16px;
        }
    </style>
</head>
<body>

    <h2>Struk Transaksi</h2>
    <p><strong>ID Transaksi:</strong> {{ $transaksi->id }}</p>
    <p><strong>Pembeli:</strong> {{ $transaksi->pembeli->nama_pembeli ?? '-' }}</p>
    <p><strong>Kasir:</strong> {{ $transaksi->kasir->name ?? '-' }}</p>
    <p><strong>Tanggal Transaksi:</strong> {{ $transaksi->tanggal_transaksi }}</p>
    <p><strong>Total Harga:</strong> Rp{{ number_format($transaksi->total_harga, 0, ',', '.') }}</p>
    <p><strong>Metode Pembayaran:</strong> {{ $transaksi->metode_pembayaran }}</p>

@if($transaksi->metode_pembayaran === 'Cash')
    <p><strong>Uang Diterima:</strong> Rp{{ number_format($transaksi->uang_diterima ?? 0, 0, ',', '.') }}</p>
    <p><strong>Uang Kembalian:</strong> Rp{{ number_format($transaksi->uang_kembalian ?? 0, 0, ',', '.') }}</p>
@else
    <p><strong>Status Pembayaran:</strong> Lunas ({{ $transaksi->metode_pembayaran }})</p>
@endif

    <hr>

    <h4>Detail Item:</h4>
    <table>
        <thead>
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

    <p class="total right-align">Total Harga: Rp{{ number_format($transaksi->total_harga, 0, ',', '.') }}</p>

    <script>
        window.onload = function() {
            window.print();
            window.onafterprint = function() {
                window.close();
            }
        }
    </script>

</body>
</html>
