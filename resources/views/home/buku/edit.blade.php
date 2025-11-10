@extends('layouts.main')
@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Edit Buku</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Edit</a></li>
                        <li class="breadcrumb-item active">Edit Buku</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('buku.update', $buku->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                             <div class="mb-3">
                             @if (isset($buku->gambar) && !empty($buku->gambar))
                             <img src="{{ url('image/' . $buku->gambar) }}" alt="" class="rounded" style="width: 100%; max-width: 100px; height: auto">
                             @else
                             <img src="{{ url('image/nophoto.png') }}" alt="" class="rounded" style="width: 100%; max-width: 100px; height: auto">
                              @endif
                             <label for="gambar" class="form-label">Gambar</label>
                              <input type="file" class="form-control" name="gambar" id="gambar" />
                             @error('gambar')
                              <div class="alert alert-danger mt-2">{{ $message }}</div>
                             @enderror
                             </div>
                           <div class="mb-3 ">
                                        <label class="form-label fw-semibold">Jenis</label>
                                        <select class="form-control rounded-3" name="id_jenis[]" required>
                                            <option value="">-- Pilih Jenis --</option>
                                            @foreach($jenis as $j)
                                                <option value="{{ $j->id }}">{{ $j->nama_jenis }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                            <div class="mb-3">
                                <label class="form-label">Judul Buku</label>
                                <input type="text" class="form-control" name="judul_buku" value="{{ $buku->judul_buku }}">
                                @error('judul_buku')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Pengarang</label>
                                <input type="text" class="form-control" name="pengarang" value="{{ $buku->pengarang }}">
                                @error('pengarang')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Penerbit</label>
                                <input type="text" class="form-control" name="penerbit" value="{{ $buku->penerbit }}">
                                @error('penerbit')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Harga</label>
                                <input type="number" class="form-control" name="harga" value="{{ $buku->harga }}">
                                @error('harga')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Stok</label>
                                <input type="number" class="form-control" name="stok" value="{{ $buku->stok }}">
                                @error('stok')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            <a href="{{ route('buku.index') }}" class="btn btn-warning text-light">Kembali</a>
                        </form>
                    </div>
                </div>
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
