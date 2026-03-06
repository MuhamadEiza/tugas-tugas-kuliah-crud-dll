@extends('master')
@section('title', 'Rekap Penjualan Terbanyak')

@section('content')
    <div class="container mt-3">
        <h2 class="text-center mb-4">REKAP PENJUALAN TERBANYAK BERDASARKAN MEREK</h2>

        <table class="table table-bordered table-striped">
            <thead class="table-success">
                <tr class="text-center">
                    <th>Merek Laptop</th>
                    <th>Total Terjual</th>
                    <th>Total Harga</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($data_lap4 as $no => $lap)
                    <tr>
                        <td class="text-center">{{ $lap->merek }}</td>
                        <td class="text-center">{{ $lap->stok_terjual }}</td>
                        <td class="text-end">
                            Rp {{ number_format($lap->total_harga, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection