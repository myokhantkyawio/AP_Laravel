@extends("layout");

@section('content');
<h3>Hello Wrold Content</h3>
@foreach ($data as $key=> $value){
    {{ $key . "= ". $value }}
}
@endforeach
@endsection