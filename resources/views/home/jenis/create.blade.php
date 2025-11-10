@extends('layouts.main')
@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Tambah Jenis</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Tambah </a></li>
              <li class="breadcrumb-item active">Tambah Jenis</li>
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

     <form action="{{ route('jenis.store')}}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="" class="form-label"> Nama jenis</label>
            <input type="text" class="form-control" name="nama_jenis" placeholder="" id=""
            value="{{ old('nama_jenis')}}"/>
            @error ('nama_jenis')
            <div class="alert alert-danger mt-2">{{$message}}
            </div>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
        <a href="{{route('jenis.index')}}" class="btn btn-warning text-light">Kembali </a>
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




