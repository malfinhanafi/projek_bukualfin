@extends('layouts.main')
@section('content')
  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Edit Kasir</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Edit</a></li>
              <li class="breadcrumb-item active">Edit Kasir</li>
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
              <form action="{{ route('kasir.update', $kasir->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                  <label>Email</label>
                  <input type="email" class="form-control" name="email" value="{{ old('email', $kasir->email) }}">
                  @error('email')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                  @enderror
                </div>

                <div class="mb-3">
                  <label>Nama Kasir</label>
                  <input type="text" class="form-control" name="name" value="{{ old('name', $kasir->name) }}">
                  @error('name')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                  @enderror
                </div>

                <div class="mb-3">
                  <label>Password</label>
                  <input type="password" class="form-control" name="password" placeholder="••••••">
                  @error('password')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                  @enderror
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('kasir.index') }}" class="btn btn-warning text-light">Kembali</a>
              </form>

            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
@endsection