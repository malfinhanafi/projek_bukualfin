@extends('layouts.main')
@section('content')
  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Edit Pembeli</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Edit</a></li>
              <li class="breadcrumb-item active">Edit Pembeli</li>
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
              <form action="{{ route('pembeli.update', $pembeli->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                  <label class="form-label">Nama Pembeli</label>
                  <input type="text" class="form-control" name="nama_pembeli"
                    value="{{ old('nama_pembeli', $pembeli->nama_pembeli) }}">
                  @error('nama_pembeli')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                  @enderror
                </div>

                <div class="mb-3">
                  <label class="form-label">Alamat</label>
                  <input type="text" class="form-control" name="alamat" value="{{ old('alamat', $pembeli->alamat) }}">
                  @error('alamat')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                  @enderror
                </div>

                <div class="mb-3">
                  <label class="form-label">No. Telepon</label>
                  <input type="text" class="form-control" name="no_telp" value="{{ old('no_telp', $pembeli->no_telp) }}">
                  @error('no_telp')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                  @enderror
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('pembeli.index') }}" class="btn btn-warning text-light">Kembali</a>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
@endsection