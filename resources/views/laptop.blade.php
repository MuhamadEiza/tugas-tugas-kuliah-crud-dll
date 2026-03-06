@extends('master')
@section('title', 'Data Laptop')

@section('content')
	<div class="container mt-3">
		@if(Session::has('pesan'))
			<div class="alert alert-danger">
				{{Session::get('pesan')}}
			</div>
		@endif
		<h2>{{__('table.title')}}</h2>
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
		<p><a href="/createlaptop">
				<button class="btn btn-success mb-2">{{__('table.input.tombol3')}}</button></a></p>

		<table class="table table-bordered table-striped">
			<thead class="table-success">
				<tr style="text-align:center">
					<th>{{__('table.input.id')}}</th>
					<th>{{__('table.input.id_laptop')}}</th>
					<th>{{__('table.input.merek')}}</th>
					<th>{{__('table.input.model')}}</th>
					<th>{{__('table.input.harga')}}</th>
					<th>{{__('table.input.stok')}}</th>
					<th>{{__('table.input.edit')}}</th>
					<th>{{__('table.input.hapus')}}</th>
				</tr>
			</thead>

			<tbody>
				@foreach ($data_laptop as $laptop)
					<tr>
						<td style="text-align:center">{{$laptop->id}}</td>
						<td style="text-align:center">{{$laptop->id_laptop}}</td>
						<td style="text-align:center">{{$laptop->merek}}</td>
						<td style="text-align:center">{{$laptop->model}}</td>
						<td style="text-align:center">{{$laptop->harga}}</td>
						<td style="text-align:center">{{number_format($laptop->stok)}}</td>
						<td style="text-align:center"><a href="{{route('ubahlaptop', $laptop->id)}}">
								<button class="btn btn-primary btn-sm">{{__('table.input.tombol1')}}</button></a></td>
						<td style="text-align:center">
							<form action="{{route('hapuslaptop', $laptop->id)}}" method="post">
								@csrf
								<button class="btn btn-danger btn-sm"
									onClick="return confirm('{{ __('table.input.validasi') }}')">{{__('table.input.tombol2')}}</button>
							</form>
						</td>
					</tr>
				@endforeach
			</tbody>
		</table>
		<a href="/laptop/en">English</a> |
		<a href="/laptop">Indonesia</a>
	</div>
@endsection