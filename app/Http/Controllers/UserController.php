<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
function  getuser()
{
    return" aryavrat"; // returning a string from controller 
}

function aboutuser()
{
    return " this is about user"; // returning a string from controller 
}

function getuserName($name)
{
    // it is dynamic routing to get data from route to controller 
    return "hello this is ".$name; // it is dynamic routing to get data from route to controller and return it as a string 
}

function getuserView()
{
    return view("user"); // route to a view from user controller 
}

function getname($name)
{
    return view( "getname" , ["name" => $name]); // dynamic  route to a view name and pass it to view from user controller 
}

function adminLogin()
{
    return view("admin.login"); // to get view inside sub folder from controller 
}}