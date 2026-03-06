@extends('master')
@section('title', 'Retur')

@section('content')
    <div class="container mt-3">

        @if(Session::has('pesan'))
            <div class="alert alert-danger text-center">
                {{ Session::get('pesan') }}
            </div>
        @endif
        <h2>{{ __('table6.title') }}</h2>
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
            <a href="/createretur">
                <button class="btn btn-success mb-2">{{ __('table6.input.tombol3') }}</button>
            </a>
        </p>

        <table class="table table-bordered table-striped">
            <thead class="table-success">
                <tr class="text-center">
                    <th>{{ __('table6.input.id') }}</th>
                    <th>{{ __('table6.input.id_retur') }}</th>
                    <th>{{ __('table6.input.id_penjualan') }}</th>
                    <th>{{ __('table6.input.id_pelanggan') }}</th>
                    <th>{{ __('table6.input.serial_number') }}</th>
                    <th>{{ __('table6.input.alasan_retur') }}</th>
                    <th>{{ __('table6.input.tanggal') }}</th>
                    <th>{{ __('table6.input.edit') }}</th>
                    <th>{{ __('table6.input.hapus') }}</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($retur as $retur)
                    <tr class="text-center">
                        <td>{{ $retur->id }}</td>
                        <td>{{ $retur->id_retur }}</td>
                        <td>{{ $retur->id_penjualan }}</td>
                        <td>{{ $retur->id_pelanggan }}</td>
                        <td>{{ $retur->serial_number }}</td>
                        <td>{{ $retur->alasan_retur }}</td>
                        <td>{{ $retur->tanggal }}</td>

                        <td>
                            <a href="{{ route('ubahretur', $retur->id) }}">
                                <button class="btn btn-primary btn-sm">Edit</button>
                            </a>
                        </td>

                        <td>
                            <form action="{{ route('hapusretur', $retur->id) }}" method="post">
                                @csrf
                                <button class="btn btn-danger btn-sm"
                                    onClick="return confirm('{{ __('table.input.validasi') }}')">
                                    Hapus
                                </button>
                            </form>
                        </td>

                    </tr>
                @endforeach
            </tbody>
        </table>
        <a href="/retur/en">English</a> |
        <a href="/retur">Indonesia</a>
    </div>
@endsection