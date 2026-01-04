<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Route;

class HomeController extends Controller
{
    public function index(){
      $data = Post::all();
    return view('welcome',compact('data'));
    }
    public function contact(){
          $data=[
        "Contact Key"=> "Contact Value"
    ];
  return view("contact",compact("data"));

    }
    public function store(Request $request){
      $post = new Post();
      $post->name =  $request->name;
      $post->description = $request->description;
      $post->save();
     return redirect("/posts");
    }
    public function create(){
      return view('create');
    }


    public function show($id){
    $post = Post::findOrFail($id);
      return view("show",compact('post'));
    }


    public function edit($id)
   {
    $post = Post::findOrFail($id);
    return view('edit',compact('post'));
    }

    public function update(Request $request, $id){
    $post = Post::findOrFail($id);
    $post->name = $request->name;
    $post->description = $request->description;
    $post->save();
    return redirect('/posts');
    }


    public function delete($id){
    Post::findOrFail($id)->delete();
     
      return redirect('/posts');
    }


//     public function mk( $name){
//           $data = [
//         "mkkey"=>"mkvalue",
//     ];
//     return $name;
//     $data = "<script>alert('data')</script>";
//  return view("mk",compact("data"));

//     }
}
