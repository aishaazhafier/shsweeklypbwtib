@extends('layouts.backend') 
@section('content')

<div class="container text-center mt-4 mb-4">
    <h3>Data Mahasiswa</h3>
</div>

<a href="/tambahmahasiswa" type="button" class="btn-outline theme-success mb-2">Tambah</a>
@if (session('success'))
    <div class="alert theme-success" role="alert">
      <p>{{session('success')}}</p>
    </div>
@endif

<form action="{{ route('mahasiswa') }}" method="GET">
  <div class="input-group mb-3">
    <input type="text" class="form-control" placeholder="Cari Mahasiswa" name="search" value="{{ request('search') }}">
    <button class="btn btn-outline-secondary" type="submit">Cari</button>
    @if(request('search'))
      <a href="{{ route('mahasiswa') }}" class="btn btn-outline-secondary">Reset</a>
    @endif
  </div>
</form>

<div class="border rounded overflow-hidden">
  <table class="table table-striped mb-0">
     <thead>
    <tr>
      <th scope="col">No</th>
      <th scope="col">Nama</th>
      <th scope="col">NIM</th>
      <th scope="col">Prodi</th>
      <th scope="col">Email</th>
      <th scope="col">No. HP</th>
      <th scope="col">Foto</th>
      <th scope="col">Aksi</th>
    </tr>
  </thead>
  <tbody>
    @foreach($datas as $data)
    <tr>
      <th scope="row">{{ $datas->firstItem() + $loop->index }}</th>
      <td>{{ $data->nama }}</td>
      <td>{{ $data->nim }}</td>
      <td>{{ $data->prodi }}</td>
      <td>{{ $data->email }}</td>
      <td>{{ $data->nohp }}</td>
      <td>
    @if($data->foto && file_exists(public_path('images/' . $data->foto)))
        <img src="{{ asset('images/' . $data->foto) }}" width="150px" alt="Foto {{ $data->nama }}">
    @else
        <span class="text-muted">Foto tidak ditemukan</span>
    @endif
</td>
      <td>
        <a href="/tampildata/{{ $data->id }}" type="button" class="btn-outline theme-primary">Edit</a>
        <a href="/hapusdata/{{ $data->id }}" type="button" class="btn-outline theme-danger" onclick="return confirm('rilll mw di apuss?')">Hapus</a>
      </td>
    </tr>
    @endforeach
  </tbody>
  </table>
  {{ $datas->links() }}
</div>
@endsection