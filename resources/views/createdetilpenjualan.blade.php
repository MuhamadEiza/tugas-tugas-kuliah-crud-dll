@extends('master')
@section('title', 'Tambah Detil Penjualan')

@section('content')
    <div class="container mb-3 mt-3">
        <h2>{{ __('form5.title') }}</h2>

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
        <form method="post" action="{{ route('savedetilpenjualan') }}">
            @csrf

            <input type="hidden" name="locale" value="{{ $locale }}">

            <div class="mb-3 mt-3">
                <label for="id_detil" class="form-label">{{ __('form5.input.id_detil') }}</label>
                <input type="text" class="form-control @error('id_detil') is-invalid @enderror" id="id_detil"
                    name="id_detil" value="{{ old('id_detil') }}">
                @error('id_detil')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 mt-3">
                <label for="id_penjualan" class="form-label">{{ __('form5.input.id_penjualan') }}</label>

                <select class="form-control @error('id_penjualan') is-invalid @enderror" id="id_penjualan"
                    name="id_penjualan">

                    <option value="">Pilih ID Penjualan</option>

                    @foreach ($penjualans as $p)
                        <option value="{{ $p->id_penjualan }}" {{ old('id_penjualan') == $p->id_penjualan ? 'selected' : '' }}>
                            {{ $p->id_penjualan }} - {{ $p->tanggal }} - {{ $p->id_pelanggan }}
                        </option>
                    @endforeach

                </select>

                @error('id_penjualan')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>



            <div class="mb-3 mt-3">
                <label for="serial_number" class="form-label">{{ __('form5.input.serial_number') }}</label>

                <select class="form-control @error('serial_number') is-invalid @enderror" id="serial_number"
                    name="serial_number">

                    <option value="">Pilih Serial Number</option>

                    @foreach ($detillaptops as $dl)
                        <option value="{{ $dl->serial_number }}">
                            {{ $dl->serial_number }} - {{ $dl->id_laptop }}
                        </option>
                    @endforeach

                </select>

                @error('serial_number')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>



            <div class="mb-3 mt-3">
                <label for="harga_jual" class="form-label">{{ __('form5.input.harga_jual') }}</label>
                <input type="number" class="form-control @error('harga_jual') is-invalid @enderror" id="harga_jual"
                    name="harga_jual" value="{{ old('harga_jual') }}">
                @error('harga_jual')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 mt-3">
                <button class="btn btn-success mb-2" type="submit">{{ __('form5.input.tombol1') }}</button>
                <button class="btn btn-secondary mb-2" type="reset">{{ __('form5.input.tombol2') }}</button>
            </div>
        </form>

        <a href="/createdetilpenjualan/en">English</a> |
        <a href="/createdetilpenjualan">Indonesia</a>
    </div>
@endsection