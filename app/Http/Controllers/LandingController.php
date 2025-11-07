<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->paginate(1);
        return view('landing.index', compact('posts'));
    }
}
