<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\BlogPost;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredProjects = Project::featured()->orderBy('order')->take(6)->get();
        $latestPosts = BlogPost::published()
            ->with(['category', 'author'])
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('home', compact('featuredProjects', 'latestPosts'));
    }
}
