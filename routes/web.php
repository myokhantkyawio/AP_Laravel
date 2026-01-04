<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;

// Route::get("/", [HomeController::class,"index"]);
// Route::get("contact",[HomeController::class,"contact"]);
// Route::get("mk",[HomeController::class,"mk"]);
Route::resource('posts',HomeController::class);
// Route::get('/', function () {
//     $data = [
//         "HomeKey"=>"Homevalue",
//     ];
//     return view('welcome',compact('data'));
// });

// Route::get("mk/{name}",function($name){
  
// });

// Route::get("contact", function (){
  
// });