@extends('master')
@section('title', 'Detil Penjualan')

@section('content')
    <div class="container mt-3">

        @if(Session::has('pesan'))
            <div class="alert alert-danger">
                {{ Session::get('pesan') }}
            </div>
        @endif

        <h2>{{ __('table5.title') }}</h2>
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
        <p>
            <a href="/createdetilpenjualan">
                <button class="btn btn-success mb-2">{{ __('table5.input.tombol3') }}</button>
            </a>
        </p>

        <table class="table table-bordered table-striped">
            <thead class="table-success">
                <tr style="text-align:center">
                    <th>{{ __('table5.input.id') }}</th>
                    <th>{{ __('table5.input.id_detil') }}</th>
                    <th>{{ __('table5.input.id_penjualan') }}</th>
                    <th>{{ __('table5.input.serial_number') }}</th>
                    <th>{{ __('table5.input.harga_jual') }}</th>
                    <th>{{ __('table5.input.edit') }}</th>
                    <th>{{ __('table5.input.hapus') }}</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($detil_penjualan as $detilpenjualan)
                    <tr>
                        <td style="text-align:center">{{ $detilpenjualan->id }}</td>
                        <td style="text-align:center">{{ $detilpenjualan->id_detil }}</td>
                        <td style="text-align:center">{{ $detilpenjualan->id_penjualan }}</td>
                        <td style="text-align:center">{{ $detilpenjualan->serial_number }}</td>
                        <td style="text-align:center">{{ $detilpenjualan->harga_jual }}</td>

                        <td style="text-align:center">
                            <a href="{{ route('ubahdetilpenjualan', $detilpenjualan->id_detil) }}">
                                <button class="btn btn-primary btn-sm">{{ __('table5.input.tombol1') }}</button>
                            </a>
                        </td>

                        <td style="text-align:center">
                            <form action="{{ route('hapusdetilpenjualan', $detilpenjualan->id_detil) }}" method="post">
                                @csrf
                                <button class="btn btn-danger btn-sm"
                                    onClick="return confirm('{{ __('table.input.validasi') }}')">
                                    {{ __('table5.input.tombol2') }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <a href="/detilpenjualan/en">English</a> |
        <a href="/detilpenjualan">Indonesia</a>
    </div>
@endsection