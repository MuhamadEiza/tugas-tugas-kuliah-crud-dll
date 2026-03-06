@extends('master')
@section('title', 'Laporan Penjualan')

@section('content')
<div class="container mt-3">
    <h2 class="text-center mb-4">LAPORAN PENJUALAN</h2>

    <table class="table table-bordered table-striped">
        <thead class="table-success">
            <tr class="text-center">
                <th>ID Penjualan</th>
                <th>ID Pelanggan</th>
                <th>Serial Number</th>
                <th>Merek Laptop</th>
                <th>Total Harga</th>
                <th>Tanggal</th>
            </tr>
        </thead>

        <tbody>
        @foreach ($data_lap1 as $lap)
            <tr>
                <td class="text-center">{{ $lap->id_penjualan }}</td>
                <td class="text-center">{{ $lap->id_pelanggan }}</td>
                <td class="text-center">{{ $lap->serial_number }}</td>
                <td class="text-center">{{ $lap->merek }}</td>
                <td class="text-center">
                    Rp {{ number_format($lap->total_harga, 0, ',', '.') }}
                </td>
                <td class="text-center">{{ $lap->tanggal }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
