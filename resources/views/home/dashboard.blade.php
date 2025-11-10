@extends('layouts.main')

@section('content')
<div class="container-fluid py-4">
    <div class="page-header mb-4">
        <h2 class="fw-bold text-primary mb-1">Dashboard</h2>

    </div>
<div class="row justify-content-center g-4 mb-4">
    <div class="col-md-3 col-sm-6">
        <a href="{{ route('buku.index') }}" class="text-decoration-none">
            <div class="card shadow-sm border-0 stat-card bg-light text-center">
                <div class="card-body">
                    <h6 class="text-muted">Total Buku</h6>
                    <h3 class="fw-bold text-primary">{{ $totalBuku }}</h3>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-3 col-sm-6">
        <a href="{{ route('pembeli.index') }}" class="text-decoration-none">
            <div class="card shadow-sm border-0 stat-card bg-light text-center">
                <div class="card-body">
                    <h6 class="text-muted">Total Pembeli</h6>
                    <h3 class="fw-bold text-success">{{ $totalPembeli }}</h3>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-3 col-sm-6">
        <a href="{{ route('transaksi.index') }}" class="text-decoration-none">
            <div class="card shadow-sm border-0 stat-card bg-light text-center">
                <div class="card-body">
                    <h6 class="text-muted">Total Transaksi</h6>
                    <h3 class="fw-bold text-warning">{{ $totalTransaksi }}</h3>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="card shadow-sm border-0 stat-card bg-light text-center">
            <div class="card-body">
                <h6 class="text-muted">Total Pendapatan</h6>
                <h3 class="fw-bold text-danger">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>
</div>
{{-- Buku dan Transaksi Terbaru --}}
<div class="row g-4 mt-4">
    {{-- Buku Terbaru --}}
    <div class="col-lg-6 col-md-12">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">📘 Buku Terbaru</h5>
                <a href="{{ route('buku.index') }}" class="text-white small">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>No</th>
                            <th>Judul</th>
                            <th>Pengarang</th>
                            <th>Penerbit</th>
                            <th>Harga</th>
                            <th>Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($bukuTerbaru as $index => $b)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $b->judul_buku }}</td>
                                <td>{{ $b->pengarang }}</td>
                                <td>{{ $b->penerbit }}</td>
                                <td>Rp {{ number_format($b->harga, 0, ',', '.') }}</td>
                                <td>
                                    @if($b->stok <= 5)
                                        <span class="badge bg-danger text-white">{{ $b->stok }}</span>
                                    @elseif($b->stok <= 10)
                                        <span class="badge bg-warning text-dark">{{ $b->stok }}</span>
                                    @else
                                        <span class="badge bg-success text-white">{{ $b->stok }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted">Belum ada data buku</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Transaksi Terbaru --}}
    <div class="col-lg-6 col-md-12">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">💰 Transaksi Terbaru</h5>
                <a href="{{ route('transaksi.index') }}" class="text-white small">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>No</th>
                            <th>ID Transaksi</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transaksiTerbaru as $index => $t)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $t->id }}</td>
                                <td>{{ \Carbon\Carbon::parse($t->created_at)->format('d M Y') }}</td>
                                <td>Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted">Belum ada transaksi</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


<style>
.card {
    border-radius: 14px;
}
.table {
    vertical-align: middle;
}
.card-header h5 {
    font-size: 1rem;
}

.stat-card {
    border-radius: 16px;
    transition: 0.3s ease;
}
.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
}
.card-header {
    font-weight: 600;
}
.table-hover tbody tr:hover {
    background-color: #f1f7ff;
}
</style>
@endsection
