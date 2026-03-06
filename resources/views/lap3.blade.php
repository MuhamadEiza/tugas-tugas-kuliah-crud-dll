@extends('master')
@section('title', 'Rekap Penjualan Tertinggi')

@section('content')
<div class="container mt-3">
    <h2 class="text-center mb-4">REKAP PENJUALAN TOTAL HARGA TERTINGGI (TOP 3)</h2>

    <table class="table table-bordered table-striped">
        <thead class="table-success">
            <tr class="text-center">
                <th>ID Penjualan</th>
                <th>ID Pelanggan</th>
                <th>Total Harga</th>
                <th>Tanggal</th>
            </tr>
        </thead>

        <tbody>
        @foreach ($data_lap3 as $no => $lap)
            <tr>
                <td class="text-center">{{ $lap->id_penjualan }}</td>
                <td class="text-center">{{ $lap->id_pelanggan }}</td>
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
