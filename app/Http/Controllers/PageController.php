<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Project;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $projects = Project::when($search, function ($query, $search) {
            return $query->where('title', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")
                ->orWhere('tags', 'like', "%{$search}%");
        })
        ->orderByDesc('is_featured')
        ->orderBy('order')
        ->get();

        $skills = Skill::orderBy('order')->get();
        $testimonials = Testimonial::orderBy('order')->get();
        $blogPosts = BlogPost::whereNotNull('published_at')->orderByDesc('published_at')->get();
        $settings = Setting::all()->pluck('value', 'key');

        return view('home', compact('projects', 'skills', 'testimonials', 'blogPosts', 'settings', 'search'));
    }
}
