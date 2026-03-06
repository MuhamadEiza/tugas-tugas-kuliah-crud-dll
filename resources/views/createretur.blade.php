@extends('master')
@section('title', 'Tambah Retur')

@section('content')
    <div class="container mb-3 mt-3">

        <h2>{{ __('form6.title') }}</h2>

        <form method="post" action="/saveretur">
            @csrf
            <input type="hidden" name="locale" value="{{ $locale }}">

            <div class="mb-3 mt-3">
                <label for="id_retur" class="form-label">{{ __('form6.input.id_retur') }}</label>
                <input type="text" class="form-control @error('id_retur') is-invalid @enderror" id="id_retur"
                    name="id_retur" value="{{ old('id_retur') }}">
                @error('id_retur')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 mt-3">
                <label for="id_penjualan" class="form-label">{{ __('form6.input.id_penjualan') }}</label>

                <select class="form-control @error('id_penjualan') is-invalid @enderror" id="id_penjualan"
                    name="id_penjualan">

                    <option value="">Pilih ID Penjualan</option>

                    @foreach ($penjualans as $p)
                        <option value="{{ $p->id_penjualan }}" {{ old('id_penjualan') == $p->id_penjualan ? 'selected' : '' }}>
                            {{ $p->id_penjualan }} - {{ $p->id_pelanggan }}
                        </option>
                    @endforeach

                </select>

                @error('id_penjualan')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>


            <div class="mb-3 mt-3">
                <label for="id_pelanggan" class="form-label">{{ __('form6.input.id_pelanggan') }}</label>

                <select class="form-control @error('id_pelanggan') is-invalid @enderror" id="id_pelanggan"
                    name="id_pelanggan">

                    <option value="">Pilih ID Pelanggan</option>

                    @foreach ($penjualans as $p)
                        <option value="{{ $p->id_pelanggan }}" {{ old('id_pelanggan') == $p->id_pelanggan ? 'selected' : '' }}>
                            {{ $p->id_pelanggan }}
                        </option>
                    @endforeach

                </select>

                @error('id_pelanggan')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>


            <div class="mb-3 mt-3">
                <label for="serial_number" class="form-label">{{ __('form6.input.serial_number') }}</label>

                <select class="form-control @error('serial_number') is-invalid @enderror" id="serial_number"
                    name="serial_number">

                    <option value="">Pilih Serial Number</option>

                    @foreach ($detilpenjualans as $dp)
                        <option value="{{ $dp->serial_number }}" {{ old('serial_number') == $dp->serial_number ? 'selected' : '' }}>
                            {{ $dp->serial_number }}
                        </option>
                    @endforeach

                </select>

                @error('serial_number')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>


            <div class="mb-3 mt-3">
                <label for="alasan_retur" class="form-label">{{ __('form6.input.alasan_retur') }}</label>
                <input type="text" class="form-control @error('alasan_retur') is-invalid @enderror" id="alasan_retur"
                    name="alasan_retur" value="{{ old('alasan_retur') }}">
                @error('alasan_retur')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 mt-3">
                <label for="tanggal" class="form-label">{{ __('form6.input.tanggal') }}</label>
                <input type="date" class="form-control @error('tanggal') is-invalid @enderror" id="tanggal" name="tanggal"
                    value="{{ old('tanggal') }}">
                @error('tanggal')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 mt-3">
                <button class="btn btn-success mb-2" type="submit">{{ __('form6.input.tombol1') }}</button>
                <button class="btn btn-success mb-2" type="reset">{{ __('form6.input.tombol2') }}</button>
            </div>
        </form>

        <a href="/createretur/en">English</a> |
        <a href="/createretur">Indonesia</a>

    </div>
@endsection