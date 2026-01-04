@extends('layout');

@section('content');
<div class="container">
    <div>

    </div>
<div class="card" style="width: 18rem;">
  <div class="card-header" style="text-align: center;">
    New Post

  </div>
  <div class="card-body">
   <form action="/posts" method="post">
   @csrf
    <div class="form-group">
    <label for="exampleInputEmail1">name address</label>
    <input type="name" class="form-control"name="name" placeholder="Enter name" required>
    </div>
     <div class="form-group">
    <label for="exampleInputEmail1">Description</label>
     <textarea name="description" class="form-control" placeholder="Enter desc"></textarea>
    </div>
  <button type="submit" class="btn btn-primary">Submit</button>
        <a href="/posts" class="btn btn-success">Back</a>
</form>

  </div>
</div>
</div>
@endsection