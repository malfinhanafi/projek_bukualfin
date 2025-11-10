@extends('layouts.main')
@section('content')
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Tambah Pembeli</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Tambah </a></li>
              <li class="breadcrumb-item active">Tambah Pembeli</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <section class="content">
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-header">
            </div>
            <div class="card-body">

              <form action="{{ route('pembeli.store')}}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                  <label for="" class="form-label"> Nama Pembeli</label>
                  <input type="text" class="form-control" name="nama_pembeli" placeholder="" id=""
                    value="{{ old('nama_pembeli')}}" />
                  @error ('nama_pembeli')
                    <div class="alert alert-danger mt-2">{{$message}}
                    </div>
                  @enderror
                </div>
                <div class="mb-3">
                  <label for="" class="form-label"> Alamat </label>
                  <input type="text" class="form-control" name="alamat" placeholder="" id=""
                    value="{{ old('alamat')}}" />
                  @error ('alamat')
                    <div class="alert alert-danger mt-2">{{$message}}
                    </div>
                  @enderror
                </div>
                <div class="mb-3">
                  <label for="" class="form-label"> No Telpon</label>
                  <input type="text" class="form-control" name="no_telp" placeholder="" id=""
                    value="{{ old('no_telp')}}" />
                  @error ('no_telp')
                    <div class="alert alert-danger mt-2">{{$message}}
                    </div>
                  @enderror
                </div>
                <button type="submit" class="btn btn-primary">Submit</button>
                <a href="{{route('pembeli.index')}}" class="btn btn-warning text-light">Kembali </a>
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