<?php

namespace App\Http\Controllers\Error_Hendler;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function index_404(){
        return view("error_handler.404.index");
    }

    public function index_coming_soon(){
        return view("error_handler.coming_soon.index");
    }
}
