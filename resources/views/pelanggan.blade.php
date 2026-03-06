@extends('master')
@section('title', 'Data Pelanggan')

@section('content')
  <div class="container mt-3">
    @if(Session::has('pesan'))
      <div class="alert alert-danger">
        {{Session::get('pesan')}}
      </div>
    @endif
    <h2>{{__('table2.title')}}</h2>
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
    <p><a href="/createpelanggan">
        <button class="btn btn-success mb-2">{{__('table2.input.tombol3')}}</button></a></p>

    <table class="table table-bordered table-striped">
      <thead class="table-success">
        <tr style="text-align:center">
          <th>{{__('table2.input.id')}}</th>
          <th>{{__('table2.input.id_pelanggan')}}</th>
          <th>{{__('table2.input.nama')}}</th>
          <th>{{__('table2.input.telepon')}}</th>
          <th>{{__('table2.input.alamat')}}</th>
          <th>{{__('table2.input.edit')}}</th>
          <th>{{__('table2.input.hapus')}}</th>
        </tr>
      </thead>

      <tbody>
        @foreach ($data_pelanggan as $pelanggan)
          <tr>
            <td style="text-align:center">{{$pelanggan->id}}</td>
            <td style="text-align:center">{{$pelanggan->id_pelanggan}}</td>
            <td style="text-align:center">{{$pelanggan->nama}}</td>
            <td style="text-align:center">{{$pelanggan->telepon}}</td>
            <td style="text-align:center">{{$pelanggan->alamat}}</td>
            <td style="text-align:center"><a href="{{route('ubahpelanggan', $pelanggan->id)}}">
                <button class="btn btn-primary btn-sm">{{__('table2.input.tombol1')}}</button></a></td>
            <td style="text-align:center">
              <form action="{{route('hapuspelanggan', $pelanggan->id)}}" method="post">
                @csrf
                <button class="btn btn-danger btn-sm"
                  onClick="return confirm('{{ __('table.input.validasi') }}')">{{__('table2.input.tombol2')}}</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
    <a href="/pelanggan/en">English</a> |
    <a href="/pelanggan">Indonesia</a>
  </div>
@endsection