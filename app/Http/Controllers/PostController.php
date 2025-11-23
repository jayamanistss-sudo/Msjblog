<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        return view('index');
    }

    public function PostDetials($id)
    {
        return "Post Details id $id ";
    }
}
