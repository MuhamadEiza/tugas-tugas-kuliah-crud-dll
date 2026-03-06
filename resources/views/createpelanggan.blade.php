@extends('master')
@section('title', 'Tambah Pelanggan')

@section('content')
    <div class="container mb-3 mt-3">
        <h2>{{__('form2.title')}}</h2>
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
        <form method="post" action="/savepelanggan">
            @csrf
            <input type="hidden" name="locale" value="{{ $locale }}">

            <div class="mb-3 mt-3">
                <label for="id_pelanggan" class="form-label">{{__('form2.input.id_pelanggan')}}</label>
                <input type="text" class="form-control @error('id_pelanggan') is-invalid @enderror" id="id_pelanggan"
                    name="id_pelanggan" value="{{old('id_pelanggan')}}">
                @error('id_pelanggan')
                    <div class="text-danger">{{$message}}</div>
                @enderror
            </div>

            <div class="mb-3 mt-3">
                <label for="nama" class="form-label">{{__('form2.input.nama')}}</label>
                <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama"
                    value="{{old('nama')}}">
                @error('nama')
                    <div class="text-danger">{{$message}}</div>
                @enderror
            </div>

            <div class="mb-3 mt-3">
                <label for="telepon" class="form-label">{{__('form2.input.telepon')}}</label>
                <input type="text" class="form-control @error('telepon') is-invalid @enderror" id="telepon" name="telepon"
                    value="{{old('telepon')}}">
                @error('telepon')
                    <div class="text-danger">{{$message}}</div>
                @enderror
            </div>

            <div class="mb-3 mt-3">
                <label for="alamat" class="form-label">{{__('form2.input.alamat')}}</label>
                <input type="text" class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat"
                    value="{{old('alamat')}}">
                @error('alamat')
                    <div class="text-danger">{{$message}}</div>
                @enderror
            </div>

            <div class="mb-3 mt-3">
                <button class="btn btn-success mb-2" type="submit">{{__('form2.input.tombol1')}}</button>
                <button class="btn btn-success mb-2" type="reset">{{__('form2.input.tombol2')}}</button>
            </div>
        </form>

        <a href="/createpelanggan/en">English</a> |
        <a href="/createpelanggan">Indonesia</a>
    </div>
@endsection