@extends('layout');

@section('content');
<div class="container">
    <div>

    </div>
<div class="card" style="width: 18rem;">
  <div class="card-header" style="text-align: center;">
    Edit Post

  </div>
  <div class="card-body">
   <form action="/posts/{{ $post->id }}" method="post">
   @csrf
   @method('PUT')
    <div class="form-group">
    <label for="exampleInputEmail1">Name</label>
    <input value="{{ $post->name }}" type="name" class="form-control"name="name" placeholder="Enter name" required>
    </div>
     <div class="form-group">
    <label for="exampleInputEmail1">Description</label>
    <textarea name="description" class="form-control" placeholder="Enter desc"></textarea>
    {{ $post->description }}
    </div>
  <button type="submit" class="btn btn-primary">Submit</button>
        <a href="/posts" class="btn btn-success">Back</a>
</form>

  </div>
</div>
</div>
@endsection