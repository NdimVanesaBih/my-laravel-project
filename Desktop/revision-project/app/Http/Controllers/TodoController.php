<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function showLogin(){
        return view('TodoController.login.create');
    }
    public function showIdex(){
        return view('TodoController.index.create');
    }
}

