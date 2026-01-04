@extends('layout');

@section('content');
<h3>Home Page</h3>
<div class="card" style="width: 18rem;">
  <img class="card-img-top" src="..." alt="Card image cap">
  <div class="card-body">
    <h5 class="card-title">
        {{ $data }}
    </h5>
    <div>
        @foreach ($data as $post )
        
    @endforeach
    </div>
    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
    <a href="#" class="btn btn-primary">Go somewhere</a>
  </div>
</div>
@endsection