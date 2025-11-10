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
                'slug' => 'technology',
                'theme' => 'bg-cyan-600'
            ],
            [
                'name' => 'Health',
                'slug' => 'health',
                'theme' => 'bg-green-600'
            ],
            [
                'name' => 'Travel',
                'slug' => 'travel',
                'theme' => 'bg-orange-600'
            ],
            [
                'name' => 'Food',
                'slug' => 'food',
                'theme' => 'bg-rose-600'
            ],
            [
                'name' => 'Fashion',
                'slug' => 'fashion',
                'theme' => 'bg-teal-600'
            ],
            [
                'name' => 'Business',
                'slug' => 'business',
                'theme' => 'bg-indigo-600'
            ],
            [
                'name' => 'Politics',
                'slug' => 'politics',
                'theme' => 'bg-pink-600'
            ],
            
        ];

        $articles = Post::latest()->take(3)->get();
        return view('landing.index', compact('posts', 'features', 'categories', 'articles'));
    }

}
