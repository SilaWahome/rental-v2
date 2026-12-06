<?php

namespace App\Http\Controllers;

use App\Models\House;
use App\Models\Post;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $houses = House::where('status', 'vacant')->latest()->get();
        $posts = Post::latest()->get();

        return response()->view('frontend.sitemap', [
            'houses' => $houses,
            'posts' => $posts,
        ])->header('Content-Type', 'text/xml');
    }
}
