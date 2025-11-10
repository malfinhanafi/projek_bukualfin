@extends('layouts.main')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1 class="m-0">Tambah Diskon</h1>
        </div>
    </div>

    <section class="content">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('diskon.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nama Diskon</label>
                        <input type="text" class="form-control" name="nama_diskon" value="{{ old('nama_diskon') }}">
                        @error('nama_diskon')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Persentase (%)</label>
                        <input type="number" class="form-control" name="persentase" value="{{ old('persentase') }}">
                        @error('persentase')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Awal</label>
                        <input type="date" class="form-control" name="tanggal_awal" value="{{ old('tanggal_awal') }}">
                        @error('tanggal_awal')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Akhir</label>
                        <input type="date" class="form-control" name="tanggal_akhir" value="{{ old('tanggal_akhir') }}">
                        @error('tanggal_akhir')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('diskon.index') }}" class="btn btn-warning text-light">Kembali</a>
                </form>
            </div>
        </div>
    </section>
</div>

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
@endsection
