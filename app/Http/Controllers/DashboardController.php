<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;

class DashboardController extends Controller
{
    public function index()
    {
        return view('posts.dashboard', [
            'totalProjects' => Project::count(),
            'totalPosts' => Post::count(),
            'publishedPosts' => Post::where('status', 'published')->count(),
            'draftPosts' => Post::where('status', 'draft')->count(),
            'latestProjects' => Project::with('category')->latest()->take(5)->get(),
            'topCategories' => Category::withCount('skills')
                ->orderByDesc('skills_count')
                ->with('skills')
                ->get(),
            // Dukungan variabel ringkasan untuk kartu modul
            'totalCategories' => Category::count(),
            'totalTechnologies' => Technology::count(),
            'totalSkills' => Skill::count(),
            'publishedProjects' => Project::where('status', 'published')->count(),
            'draftProjects' => Project::where('status', 'draft')->count(),
            'skills' => Skill::with('category')->latest()->take(10)->get(),
        ]);
    }
}
