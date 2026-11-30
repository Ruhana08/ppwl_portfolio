<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;
use App\Models\Contact;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // Semua key cache portfolio (satu sumber untuk widget dan tombol bersihkan).
    public const CACHE_KEYS = [
        'portfolio.featured' => 'Projects (Home)',
        'portfolio.skills' => 'Skills',
        'portfolio.categories' => 'Categories',
        'portfolio.experiences' => 'Experiences',
        'portfolio.educations' => 'Educations',
    ];

    public function clearCache()
    {
        foreach (array_keys(self::CACHE_KEYS) as $key) {
            Cache::forget($key);
        }

        return redirect()->route('dashboard')
            ->with('success', 'Cache portfolio berhasil dibersihkan.');
    }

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
            'totalCategories' => Category::count(),
            'totalTechnologies' => Technology::count(),
            'totalSkills' => Skill::count(),
            'publishedProjects' => Project::where('status', 'published')->count(),
            'draftProjects' => Project::where('status', 'draft')->count(),
            'skills' => Skill::with('category')->latest()->take(10)->get(),

            'totalMessages' => Contact::count(),
            'unreadMessages' => Contact::where('is_read', false)->count(),

            'cacheStatus' => collect(self::CACHE_KEYS)
                ->mapWithKeys(fn ($label, $key) => [$key => ['label' => $label, 'active' => Cache::has($key)]]),
            'pendingJobs' => DB::table('jobs')->count(),
            'failedJobs' => DB::table('failed_jobs')->count(),
        ]);
    }
}