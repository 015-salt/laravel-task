<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TopController extends Controller
{
    public function topView(){
        return view('top');
    }
      public function helloView(){
        return view('hello');
    }
}
