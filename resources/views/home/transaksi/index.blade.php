@extends('layouts.main')

@section('content')
    <div class="dashboard-ecommerce">
        <div class="container-fluid dashboard-content ">
            <div class="page-header">
                <h2 class="pageheader-title">Data Transaksi</h2>
                <p class="pageheader-text">Kelola data transaksi dengan mudah melalui halaman ini.</p>
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif


            <div class="card">
                <h5 class="card-header">Data Transaksi</h5>
                <div class="card-body">
                    <a href="{{ route('transaksi.create') }}" class="btn btn-primary mb-3">
                        Tambah Transaksi <i class="fas fa-plus"></i>
                    </a>

                    <div class="table-responsive">
                        <table class="table" id="dataTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>ID Pembeli</th>
                                    <th>ID Kasir</th>
                                    <th>Tanggal Transaksi</th>
                                    <th>Total Harga</th>
                                    <th>Metode Pembayaran</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($transaksi as $t)

                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $t->id_pembeli }}</td>
                                        <td>{{ $t->id_kasir }}</td>
                                        <td>{{ $t->tanggal_transaksi }}</td>
                                        <td>{{ $t->total_harga }}</td>
                                        <td>{{ $t->metode_pembayaran }}</td>
                                        </form>

                                        <td>
                                            <a href="{{ route('transaksi.detail', $t->id) }}"
                                                class="btn btn-info btn-sm text-white">
                                                Detail <i class="fas fa-eye"></i>
                                            </a>

                                    </tr>
                                    </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@if (session('success'))
    <script>
        Swal.fire({
            title: 'BERHASIL!',
            text: '{{ session("success") }}',
            icon: 'success',
            confirmButtonText: 'Oke',
            confirmButtonColor: '#3085d6'
        }).then(() => {
            location.reload();
        });
    </script>
@endif