@extends('master')
@section('title', 'Rekap Penjualan Per Tanggal')

@section('content')
    <div class="container mt-3">
        <h2 class="text-center mb-4">REKAP PENJUALAN PER TANGGAL</h2>

        <table class="table table-bordered table-striped">
            <thead class="table-success">
                <tr class="text-center">    
                    <th>Tanggal</th>
                    <th>Total Transaksi</th>
                    <th>Total Penjualan</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($data_lap5 as $no => $lap)
                    <tr>
                        <td class="text-center">{{ $lap->tanggal }}</td>
                        <td class="text-center">{{ $lap->total_transaksi }}</td>
                        <td class="text-center">
                            Rp {{ number_format($lap->total_penjualan, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection