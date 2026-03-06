@extends('master')
@section('title', 'Edit Laptop')

@section('content')
<div class="container mb-3 mt-3">
    <h2>Edit Data Laptop</h2>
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
    <form method="post" action="{{ route('modiflaptop', $laptop->id) }}">
        @csrf

        <div class="mb-3 mt-3">
            <label for="id_laptop" class="form-label">ID Laptop :</label>
            <input type="text" 
                   class="form-control @error('id_laptop') is-invalid @enderror" 
                   id="id_laptop" name="id_laptop" value="{{ $laptop->id_laptop }}">
            @error('id_laptop')
                <div class="text-danger">{{$message}}</div>
            @enderror
        </div>

        <div class="mb-3 mt-3">
            <label for="merek" class="form-label">Merek :</label>
            <input type="text" 
                   class="form-control @error('merek') is-invalid @enderror" 
                   id="merek" name="merek" value="{{ $laptop->merek }}">
            @error('merek')
                <div class="text-danger">{{$message}}</div>
            @enderror
        </div>

        <div class="mb-3 mt-3">
            <label for="model" class="form-label">Model :</label>
            <input type="text" 
                   class="form-control @error('model') is-invalid @enderror" 
                   id="model" name="model" value="{{ $laptop->model }}">
            @error('model')
                <div class="text-danger">{{$message}}</div>
            @enderror
        </div>

        <div class="mb-3 mt-3">
            <label for="harga" class="form-label">Harga :</label>
            <input type="text" 
                   class="form-control @error('harga') is-invalid @enderror" 
                   id="harga" name="harga" value="{{ $laptop->harga }}">
            @error('harga')
                <div class="text-danger">{{$message}}</div>
            @enderror
        </div>

        <div class="mb-3 mt-3">
            <label for="stok" class="form-label">Stok :</label>
            <input type="number" 
                   class="form-control @error('stok') is-invalid @enderror" 
                   id="stok" name="stok" value="{{ $laptop->stok }}">
            @error('stok')
                <div class="text-danger">{{$message}}</div>
            @enderror
        </div>

        <div class="mb-3 mt-3">
            <button class="btn btn-success mb-2" type="submit">Simpan</button>
            <button class="btn btn-secondary mb-2" type="reset">Batal</button>
            <a href="/laptop" class="btn btn-danger mb-2">Kembali</a>
        </div>
    </form>
</div>
@endsection
