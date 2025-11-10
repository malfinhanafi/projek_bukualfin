@extends('layouts.main')

@section('content')
<div class="dashboard-ecommerce">
    <div class="container-fluid dashboard-content ">
        <div class="page-header">
            <h2 class="pageheader-title">Data Jenis</h2>
            <p class="pageheader-text">Kelola data jenis dengan mudah melalui halaman ini.</p>
        </div>

        @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <div class="card">
            <h5 class="card-header">Data Jenis</h5>
            <div class="card-body">
                <a href="{{ route('jenis.create') }}" class="btn btn-primary mb-3">
                    Tambah jenis <i class="fas fa-plus"></i>
                </a>

                <div class="table-responsive">
                    <table class="table" id="dataTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Jenis</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($jenis as $j)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $j->nama_jenis }}</td>
                                <td>
                                    <a href="{{ route('jenis.edit', $j->id) }}" class="btn btn-warning btn-sm text-light">
                                        Edit <i class="fas fa-edit text-light"></i>
                                    </a>

                                    <form action="{{ route('jenis.destroy', $j->id) }}" method="POST"
                                          class="d-inline form-hapus">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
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
</script>
@endif
@endpush
