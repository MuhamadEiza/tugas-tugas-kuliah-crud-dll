@extends('master')
@section('title', 'Edit Detil Penjualan')

@section('content')
    <div class="container mb-3 mt-3">
        <h2>Edit Detil Penjualan</h2>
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

        <form method="post" action="{{ route('modifdetilpenjualan', $detil->id) }}">
            @csrf

            <div class="mb-3 mt-3">
                <label for="id_detil" class="form-label">ID Detil:</label>
                <input type="text" class="form-control @error('id_detil') is-invalid @enderror" id="id_detil"
                    name="id_detil" value="{{ $detil->id_detil }}">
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
                        <option value="{{ $p->id_penjualan }}" {{ old('id_penjualan', $detil->id_penjualan) == $p->id_penjualan ? 'selected' : '' }}>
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
                        <option value="{{ $dl->serial_number }}" {{ old('serial_number', $detil->serial_number) == $dl->serial_number ? 'selected' : '' }}>
                            {{ $dl->serial_number }} - {{ $dl->id_laptop }}
                        </option>
                    @endforeach

                </select>

                @error('serial_number')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>


            <div class="mb-3 mt-3">
                <label for="harga_jual" class="form-label">Harga Jual:</label>
                <input type="number" class="form-control @error('harga_jual') is-invalid @enderror" id="harga_jual"
                    name="harga_jual" value="{{ $detil->harga_jual }}">
                @error('harga_jual')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 mt-3">
                <button class="btn btn-success mb-2" type="submit">Simpan</button>
                <button class="btn btn-secondary mb-2" type="reset">Reset</button>
                <a href="/detilpenjualan" class="btn btn-danger mb-2">Kembali</a>
            </div>

        </form>
    </div>
@endsection