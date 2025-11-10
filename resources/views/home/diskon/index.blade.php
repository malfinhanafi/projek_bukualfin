@extends('layouts.main')

@section('content')
<div class="dashboard-ecommerce">
    <div class="container-fluid dashboard-content">
        <div class="page-header">
            <h2 class="pageheader-title">Data Diskon</h2>
            <p class="pageheader-text">Kelola data diskon dengan mudah melalui halaman ini.</p>
        </div>

        @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <div class="card">
            <h5 class="card-header">Data Diskon</h5>
            <div class="card-body">
                <a href="{{ route('diskon.create') }}" class="btn btn-primary mb-3">
                    Tambah Diskon <i class="fas fa-plus"></i>
                </a>

                <div class="table-responsive">
                    <table class="table table-bordered text-center" id="dataTable">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Diskon</th>
                                <th>Persentase (%)</th>
                                <th>Tanggal Awal</th>
                                <th>Tanggal Akhir</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($diskons as $d)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $d->nama_diskon }}</td>
                                <td>{{ $d->persentase }}</td>
                                <td>{{ $d->tanggal_awal }}</td>
                                <td>{{ $d->tanggal_akhir }}</td>
                                <td>
                                    <a href="{{ route('diskon.edit', $d->id) }}" class="btn btn-warning btn-sm text-light">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('diskon.destroy', $d->id) }}" method="POST" class="d-inline form-hapus">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm text-light">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-muted">Belum ada data diskon.</td>
                            </tr>
                            @endforelse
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
});
</script>
@endif
@endpush
