@extends('master')
@section('title', 'Tambah Detil Laptop')

@section('content')
    <div class="container mb-3 mt-3">
        <h2>{{ __('form4.title') }}</h2>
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
        <form method="post" action="/savedetillaptop">
            @csrf
            <input type="hidden" name="locale" value="{{ $locale }}">
            
            <div class="mb-3 mt-3">
                <label for="id_laptop" class="form-label">{{ __('form4.input.id_laptop') }}</label>
                <select class="form-control @error('id_laptop') is-invalid @enderror" id="id_laptop" name="id_laptop">

                    <option value="">Pilih Laptop</option>

                    @foreach ($laptop as $item)
                        <option value="{{ $item->id_laptop }}" {{ old('id_laptop') == $item->id_laptop ? 'selected' : '' }}>
                            {{ $item->id_laptop }} - {{ $item->merek }} {{ $item->model }}
                        </option>
                    @endforeach
                </select>

                @error('id_laptop')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>


            <div class="mb-3 mt-3">
                <label for="serial_number" class="form-label">{{ __('form4.input.serial_number') }}</label>
                <input type="text" class="form-control @error('serial_number') is-invalid @enderror" id="serial_number"
                    name="serial_number" value="{{ old('serial_number') }}">
                @error('serial_number')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 mt-3">
                <button class="btn btn-success mb-2" type="submit">{{ __('form4.input.tombol1') }}</button>
                <button class="btn btn-secondary mb-2" type="reset">{{ __('form4.input.tombol2') }}</button>
            </div>
        </form>

        <a href="/createdetillaptop/en">English</a> |
        <a href="/createdetillaptop">Indonesia</a>
    </div>
@endsection