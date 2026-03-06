@extends('master')
@section('title', 'Edit Penjualan')

@section('content')
    <div class="container mb-3 mt-3">
        <h2>Edit Data Penjualan</h2>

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

        <form method="post" action="{{ route('modifpenjualan', $penjualan->id) }}">
            @csrf

            <div class="mb-3 mt-3">
                <label for="id_penjualan" class="form-label">ID Penjualan :</label>
                <input type="text" class="form-control @error('id_penjualan') is-invalid @enderror" id="id_penjualan"
                    name="id_penjualan" value="{{ $penjualan->id_penjualan }}">
                @error('id_penjualan')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 mt-3">
                <label for="id_pelanggan" class="form-label">{{ __('form3.input.id_pelanggan') }}</label>

                <select class="form-control @error('id_pelanggan') is-invalid @enderror" id="id_pelanggan"
                    name="id_pelanggan">

                    <option value="">Pilih Pelanggan</option>

                    @foreach ($pelanggan as $item)
                        <option value="{{ $item->id_pelanggan }}" {{ old('id_pelanggan', $penjualan->id_pelanggan) == $item->id_pelanggan ? 'selected' : '' }}>
                            {{ $item->nama }} - {{ $item->id_pelanggan }}
                        </option>
                    @endforeach

                </select>

                @error('id_pelanggan')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>



            <input type="hidden" name="total_harga" value="{{ $penjualan->total_harga }}">

            <div class="mb-3 mt-3">
                <label for="tanggal" class="form-label">Tanggal :</label>
                <input type="date" class="form-control @error('tanggal') is-invalid @enderror" id="tanggal" name="tanggal"
                    value="{{ $penjualan->tanggal }}">
                @error('tanggal')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 mt-3">
                <button class="btn btn-success mb-2" type="submit">Simpan</button>
                <button class="btn btn-secondary mb-2" type="reset">Reset</button>
                <a href="/penjualan" class="btn btn-danger mb-2">Kembali</a>
            </div>

        </form>
    </div>
@endsection