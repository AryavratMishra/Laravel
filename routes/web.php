<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController; // to use controller file

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return view('hello');
}); // defualt route method

Route::view('/hello','hello'); //shortcut way to route a view

Route::view('/home','home'); //shortcut way to route a view

Route::get('/iphone', function () {
    return view('mobile');
});
Route::get('/form', function () {
    return view('form');
});
Route::get('/about/{name}', function ($name) {
    echo $name;
    return view('about');
}); // pass name as route parameter

Route::get('/about1/{name}', function ($name) {
    return view('about1',['name'=> $name]); //pass name as route parameter to the view
});

route:: redirect('/home','/form'); //redirect from one route to another route

Route::get('/users', [UserController::class, 'getuser']); // route to a controller function to get data from controller to view 
Route::get('aboutuser', [UserController::class, 'aboutuser']); // route to a controller function to get data from controller to view 
Route::get('getusername/{name}', [UserController::class, 'getuserName']); // dynamic routing to get data from user to controller
Route::get('user', [UserController::class, 'getuserView']); // route to a view from user controller 
Route::get('getname/{name}', [UserController::class, 'getname']); // dynamic  route to a view name and pass it to view from user controller 
Route::post('/submit', [UserController::class, 'store']);
Route::get('admin', [UserController::class, 'adminLogin']); // to get view inside sub folder from controller 
