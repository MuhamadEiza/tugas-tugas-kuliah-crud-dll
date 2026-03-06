@extends('master')
@section('title', 'Tambah Laptop')

@section('content')
    <div class="container mb-3 mt-3">
        <h2>{{__('form.title')}}</h2>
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
        <form method="post" action="/savelaptop">
            @csrf
            <input type="hidden" name="locale" value="{{ $locale }}">

            <div class="mb-3 mt-3">
                <label for="id_laptop" class="form-label">{{__('form.input.id_laptop')}}</label>
                <input type="text" class="form-control @error('id_laptop') is-invalid @enderror" id="id_laptop"
                    name="id_laptop" value="{{old('id_laptop')}}">
                @error('id_laptop')
                    <div class="text-danger">{{$message}}</div>
                @enderror
            </div>

            <div class="mb-3 mt-3">
                <label for="merek" class="form-label">{{__('form.input.merek')}}</label>
                <input type="text" class="form-control @error('merek') is-invalid @enderror" id="merek" name="merek"
                    value="{{old('merek')}}">
                @error('merek')
                    <div class="text-danger">{{$message}}</div>
                @enderror
            </div>

            <div class="mb-3 mt-3">
                <label for="model" class="form-label">{{__('form.input.model')}}</label>
                <input type="text" class="form-control @error('model') is-invalid @enderror" id="model" name="model"
                    value="{{old('model')}}">
                @error('model')
                    <div class="text-danger">{{$message}}</div>
                @enderror
            </div>

            <div class="mb-3 mt-3">
                <label for="harga" class="form-label">{{__('form.input.harga')}}</label>
                <input type="text" class="form-control @error('harga') is-invalid @enderror" id="harga" name="harga"
                    value="{{old('harga')}}">
                @error('harga')
                    <div class="text-danger">{{$message}}</div>
                @enderror
            </div>

            <div class="mb-3 mt-3">
                <label for="stok" class="form-label">{{__('form.input.stok')}}</label>
                <input type="text" class="form-control @error('stok') is-invalid @enderror" id="stok" name="stok"
                    value="{{old('stok')}}">
                @error('stok')
                    <div class="text-danger">{{$message}}</div>
                @enderror
            </div>

            <div class="mb-3 mt-3">
                <button class="btn btn-success mb-2" type="submit">{{__('form.input.tombol1')}}</button>
                <button class="btn btn-success mb-2" type="reset">{{__('form.input.tombol2')}}</button>
            </div>
        </form>

        <a href="/createlaptop/en">English</a> |
        <a href="/createlaptop">Indonesia</a>
    </div>
@endsection