@extends('master')
@section('title', 'Data Penjualan')

@section('content')
	<div class="container mt-3">
		@if(Session::has('pesan'))
			<div class="alert alert-danger">
				{{Session::get('pesan')}}
			</div>
		@endif
		<h2>{{__('table3.title')}}</h2>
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
		<p><a href="/createpenjualan">
				<button class="btn btn-success mb-2">{{__('table3.input.tombol3')}}</button></a></p>

		<table class="table table-bordered table-striped">
			<thead class="table-success">
				<tr style="text-align:center">
					<th>{{__('table3.input.id')}}</th>
					<th>{{__('table3.input.id_penjualan')}}</th>
					<th>{{__('table3.input.id_pelanggan')}}</th>
					<th>{{__('table3.input.total_harga')}}</th>
					<th>{{__('table3.input.tanggal')}}</th>
					<th>{{__('table3.input.edit')}}</th>
					<th>{{__('table3.input.hapus')}}</th>
				</tr>
			</thead>

			<tbody>
				@foreach ($data_penjualan as $penjualan)
					<tr>
						<td style="text-align:center">{{$penjualan->id}}</td>
						<td style="text-align:center">{{$penjualan->id_penjualan}}</td>
						<td style="text-align:center">{{$penjualan->id_pelanggan}}</td>
						<td style="text-align:center">{{$penjualan->total_harga}}</td>
						<td style="text-align:center">{{$penjualan->tanggal}}</td>
						<td style="text-align:center"><a href="{{route('ubahpenjualan', $penjualan->id)}}">
								<button class="btn btn-primary btn-sm">{{__('table3.input.tombol1')}}</button></a></td>
						<td style="text-align:center">
							<form action="{{route('hapuspenjualan', $penjualan->id)}}" method="post">
								@csrf
								<button class="btn btn-danger btn-sm"
									onClick="return confirm('{{ __('table.input.validasi') }}')">{{__('table3.input.tombol2')}}</button>
							</form>
						</td>
					</tr>
				@endforeach
			</tbody>
		</table>
		<a href="/penjualan/en">English</a> |
		<a href="/penjualan">Indonesia</a>
	</div>
@endsection