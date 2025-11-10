@extends('layouts.main')
@section('content')
<div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Edit Jenis</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Edit</a></li>
              <li class="breadcrumb-item active">Edit Jenis</li>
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
              <form action="{{ route('jenis.update', $jenis->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                  <label class="form-label">Nama Jenis</label>
                  <input type="text" class="form-control" name="nama_jenis"
                         value="{{ old('nama_jenis', $jenis->nama_jenis) }}">
                  @error('nama_jenis')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                  @enderror
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('jenis.index') }}" class="btn btn-warning text-light">Kembali</a>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
</div>
@endsection
