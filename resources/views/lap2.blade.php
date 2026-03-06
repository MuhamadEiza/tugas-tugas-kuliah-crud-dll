@extends('master')
@section('title', 'Laporan Retur')

@section('content')
<div class="container mt-3">
  <h2 style="text-align:center; margin-bottom:20px;">
    LAPORAN RETUR
  </h2>

  <table class="table table-bordered table-striped">
    <thead class="table-danger">
      <tr style="text-align:center">
        <th>ID Retur</th>
        <th>ID Penjualan</th>
        <th>ID Pelanggan</th>
        <th>Serial Number</th>
        <th>Alasan Retur</th>
        <th>Tanggal</th>
      </tr>
    </thead>

    <tbody>
      @foreach ($data_lap2 as $lap2)
      <tr>
        <td style="text-align:center">{{ $lap2->id_retur }}</td>
        <td style="text-align:center">{{ $lap2->id_penjualan }}</td>
        <td style="text-align:center">{{ $lap2->id_pelanggan }}</td>
        <td style="text-align:center">{{ $lap2->serial_number }}</td>
        <td>{{ $lap2->alasan_retur }}</td>
        <td style="text-align:center">{{ $lap2->tanggal }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection
