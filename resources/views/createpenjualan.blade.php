@extends('master')
@section('title', 'Tambah Penjualan')

@section('content')
    <div class="container mb-3 mt-3">
        <h2>{{__('form3.title')}}</h2>

        <form method="post" action="{{ route('savepenjualan') }}">
            @csrf
            <input type="hidden" name="locale" value="{{ $locale }}">

            <div class="mb-3 mt-3">
                <label for="id_penjualan" class="form-label">{{__('form3.input.id_penjualan')}}</label>
                <input type="text" class="form-control @error('id_penjualan') is-invalid @enderror" id="id_penjualan"
                    name="id_penjualan" value="{{ old('id_penjualan') }}">
                @error('id_penjualan')
                    <div class="text-danger">{{$message}}</div>
                @enderror
            </div>

            <div class="mb-3 mt-3">
                <label for="id_pelanggan" class="form-label">{{ __('form3.input.id_pelanggan') }}</label>

                <select class="form-control @error('id_pelanggan') is-invalid @enderror" id="id_pelanggan"
                    name="id_pelanggan">

                    <option value="">Pilih Pelanggan</option>

                    @foreach ($pelanggan as $item)
                        <option value="{{ $item->id_pelanggan }}" {{ old('id_pelanggan') == $item->id_pelanggan ? 'selected' : '' }}>
                            {{ $item->nama }} - {{ $item->id_pelanggan }}
                        </option>
                    @endforeach
                </select>

                @error('id_pelanggan')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>


           <input type="hidden" name="total_harga" value="">

            <div class="mb-3 mt-3">
                <label for="tanggal" class="form-label">{{__('form3.input.tanggal')}}</label>
                <input type="date" class="form-control @error('tanggal') is-invalid @enderror" id="tanggal" name="tanggal"
                    value="{{old('tanggal')}}">
                @error('tanggal')
                    <div class="text-danger">{{$message}}</div>
                @enderror
            </div>

            <div class="mb-3 mt-3">
                <button class="btn btn-success mb-2" type="submit">{{__('form3.input.tombol1')}}</button>
                <button class="btn btn-secondary mb-2" type="reset">{{__('form3.input.tombol2')}}</button>
            </div>
        </form>

        <a href="/createpenjualan/en">English</a> |
        <a href="/createpenjualan">Indonesia</a>
    </div>
@endsection