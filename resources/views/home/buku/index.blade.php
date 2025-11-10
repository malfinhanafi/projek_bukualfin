@extends('layouts.main')

@section('content')
<div class="dashboard-ecommerce">
    <div class="container-fluid dashboard-content ">
        <div class="page-header">
            <h2 class="pageheader-title">Data Buku</h2>
            <p class="pageheader-text">Kelola data buku dengan mudah melalui halaman ini.</p>
        </div>

        @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <div class="card">
            <h5 class="card-header">Data Buku</h5>
            <div class="card-body">
                <a href="{{ route('buku.create') }}" class="btn btn-primary mb-3">
                    Tambah Buku <i class="fas fa-plus"></i>
                </a>

                <div class="table-responsive">
                    <table class="table" id="dataTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <td>Gambar</td>
                                <th>ID Jenis</th>
                                <th>Judul Buku</th>
                                <th>Pengarang</th>
                                <th>Penerbit</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
    @foreach ($buku as $b)
    <tr>
        <td>{{ $loop->iteration }}</td>

        <td>
            @if ($b->gambar && file_exists(public_path('image/' . $b->gambar)))
                <img src="{{ asset('image/' . $b->gambar) }}"
                     alt="{{ $b->judul_buku }}"
                     class="rounded"
                     style="width: 80px; height: 100px; object-fit: cover;">
            @else
                <img src="{{ asset('image/nophoto.jpg') }}"
                     alt="No Photo"
                     class="rounded"
                     style="width: 80px; height: 100px; object-fit: cover;">
            @endif
        </td>

        <td>{{ $b->id_jenis }}</td>
        <td>{{ $b->judul_buku }}</td>
        <td>{{ $b->pengarang }}</td>
        <td>{{ $b->penerbit }}</td>
        <td>{{ $b->harga }}</td>
        <td>{{ $b->stok }}</td>
        
        <td>
            <a href="{{ route('buku.edit', $b->id) }}" class="btn btn-warning btn-sm text-light">
                Edit <i class="fas fa-edit text-light"></i>
            </a>

            <form action="{{ route('buku.destroy', $b->id) }}" method="POST"
                  class="d-inline form-hapus">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm text-light">
                    Hapus <i class="fas fa-trash"></i>
                </button>
            </form>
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('.form-hapus');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: 'Data ini akan dihapus permanen.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});
</script>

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
@endpush
