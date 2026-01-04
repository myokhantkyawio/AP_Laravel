@extends('layout');

@section('content');
<div class="container">
    <div>
        <a href="posts" class="btn btn-success">Back</a>
    </div>
    <h3>Contents</h3>

<div class="card" style="width: 18rem;">
  <div class="card-body">
      <div>
            <h5 class="card-title">{{ $post->name }}</h5>
            <p class="card-text">{{ $post->description }}</p>
        
        </div>
        <hr>

    
    
    <a href="#" class="btn btn-primary">Go somewhere</a>
  </div>
</div>
</div>
@endsection