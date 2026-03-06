@extends('master')
@section('title', 'Edit Pelanggan')

@section('content')
    <div class="container mb-3 mt-3">
        <h2>Edit Data Pelanggan</h2>

        {{--
        @if(count($errors) > 0)
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                <li>{{$err}}</li>
                @endforeach
            </ul>
        </div>
        @endif
        --}}
        <form method="post" action="{{ route('modifpelanggan', $pelanggan->id) }}">
            @csrf

            <div class="mb-3 mt-3">
                <label for="id_pelanggan" class="form-label">ID Pelanggan :</label>
                <input type="text" class="form-control @error('id_pelanggan') is-invalid @enderror" id="id_pelanggan"
                    name="id_pelanggan" value="{{ $pelanggan->id_pelanggan }}">
                @error('id_pelanggan')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 mt-3">
                <label for="nama" class="form-label">Nama :</label>
                <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama"
                    value="{{ $pelanggan->nama }}">
                @error('nama')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 mt-3">
                <label for="telepon" class="form-label">Telepon :</label>
                <input type="text" class="form-control @error('telepon') is-invalid @enderror" id="telepon" name="telepon"
                    value="{{ $pelanggan->telepon }}">
                @error('telepon')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 mt-3">
                <label for="alamat" class="form-label">Alamat :</label>
                <input type="text" class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat"
                    value="{{ $pelanggan->alamat }}">
                @error('alamat')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 mt-3">
                <button class="btn btn-success mb-2" type="submit">Simpan</button>
                <button class="btn btn-secondary mb-2" type="reset">Reset</button>
                <a href="/pelanggan" class="btn btn-danger mb-2">Kembali</a>
            </div>

        </form>
    </div>
@endsection