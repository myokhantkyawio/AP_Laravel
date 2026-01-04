<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class HomeController extends Controller
{
    public function index(){
      $data = Post::all();
      dd($data);
    return view('welcome',compact('data'));
    }
    public function contact(){
          $data=[
        "Contact Key"=> "Contact Value"
    ];
  return view("contact",compact("data"));

    }
    public function mk( $name){
          $data = [
        "mkkey"=>"mkvalue",
    ];
    return $name;
    $data = "<script>alert('data')</script>";
 return view("mk",compact("data"));

    }
}
