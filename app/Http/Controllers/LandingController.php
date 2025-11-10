<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->paginate(1);
        $features = [
            [
                'icon' => '✨',
                'title' => 'Konten Komperehensif',
                'description' => 'Kami menyediakan konten yang mendalam dan informatif untuk memenuhi kebutuhan'
                
            ],
            [
                'icon' => '🗂️',
                'title' => 'Struktur Terorganisir',
                'description' => 'Konten kami disusun dengan rapi sehingga mudah dinavigasi dan dipahami.'
            ],
            [
                'icon' => '📱',
                'title' => 'Akses Mudah',
                'description' => 'Nikmati akses mudah ke konten kami kapan saja dan di mana saja.'
            ],
        ]; 
        $categories = [
            [
                'name' => 'Technology',
                'theme' => 'bg-cyan-600'
            ],
            [
                'name' => 'Health',
                'theme' => 'bg-green-600'
            ],
            [
                'name' => 'Travel',
                'theme' => 'bg-orange-600'
            ],
            [
                'name' => 'Food',
                'theme' => 'bg-rose-600'
            ],
            [
                'name' => 'Fashion',
                'theme' => 'bg-teal-600'
            ],
            [
                'name' => 'Business',
                'theme' => 'bg-indigo-600'
            ],
            [
                'name' => 'Politics',
                'theme' => 'bg-pink-600'
            ],
            
        ];

        $articles = Post::latest()->take(3)->get();
        return view('landing.index', compact('posts', 'features', 'categories', 'articles'));
    }

    public function show(Post $post)
    {
        return view('landing.detail-post', compact('post'));
    }

}
