@extends('master')
@section('title', 'Detil Laptop')

@section('content')
    <div class="container mt-3">

        @if(Session::has('pesan'))
            <div class="alert alert-danger">
                {{ Session::get('pesan') }}
            </div>
        @endif

        <h2>{{ __('table4.title') }}</h2>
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
            <a href="/createdetillaptop">
                <button class="btn btn-success mb-2">{{ __('table4.input.tombol3') }}</button>
            </a>
        </p>

        <table class="table table-bordered table-striped">
            <thead class="table-success">
                <tr style="text-align:center">
                    <th>{{ __('table4.input.id') }}</th>
                    <th>{{ __('table4.input.id_laptop') }}</th>
                    <th>{{ __('table4.input.serial_number') }}</th>
                    <th>{{ __('table4.input.edit') }}</th>
                    <th>{{ __('table4.input.hapus') }}</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($data_detillaptop as $detillaptop)
                    <tr>
                        <td style="text-align:center">{{ $detillaptop->id }}</td>
                        <td style="text-align:center">{{ $detillaptop->id_laptop }}</td>
                        <td style="text-align:center">{{ $detillaptop->serial_number }}</td>

                        <td style="text-align:center">
                            <a href="{{ route('ubahdetillaptop', $detillaptop->id) }}">
                                <button class="btn btn-primary btn-sm">{{ __('table4.input.tombol1') }}</button>
                            </a>
                        </td>

                        <td style="text-align:center">
                            <form action="{{ route('hapusdetillaptop', $detillaptop->id) }}" method="post">
                                @csrf
                                <button class="btn btn-danger btn-sm"
                                    onClick="return confirm('{{ __('table.input.validasi') }}')">
                                    {{ __('table4.input.tombol2') }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>

        <a href="/detillaptop/en">English</a> |
        <a href="/detillaptop">Indonesia</a>
    </div>
@endsection