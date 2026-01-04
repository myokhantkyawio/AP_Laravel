@extends('layout');

@section('content');
<div class="container">
    <div>
        <a href="posts/create" class="btn btn-success">New Post</a>
    </div>
    <h3>Contents</h3>

<div class="card" style="width: 18rem;">
  <div class="card-body">
    
        @foreach ($data as $post )
        <div>
            <h5 class="card-title">{{ $post->name }}</h5>
            <p class="card-text">{{ $post->description }}</p>
            <a href="/posts/{{ $post->id }}" class="btn btn-primary">View</a>
            <a href="/posts/{{ $post->id }}/edit" class="btn btn-warning">Edit</a>
            <form action="/posts/{{ $post->id }}" method="post">
            @csrf
            @method('DELETE');
                <button class="btn btn-danger" type="submit">Delete</button>
            </form>
        </div>

        <hr>
    @endforeach

    
  </div>
</div>
</div>
@endsection