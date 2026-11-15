<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function home()
    {
        return view('home');
    }

    
    public function projects(Request $request)
    {
        $query = Project::with('category', 'technologies')
            ->where('status', 'published')
            ->when($request->search, fn ($q, $s) =>
                $q->where(fn ($w) => $w->where('name', 'like', "%{$s}%")
                    ->orWhere('short_description', 'like', "%{$s}%")
                    ->orWhere('description', 'like', "%{$s}%")))
            ->when($request->category, fn ($q, $c) =>
                $q->whereHas('category', fn ($w) => $w->where('slug', $c)))
            ->when($request->technology, fn ($q, $t) =>
                $q->whereHas('technologies', fn ($w) => $w->where('technologies.id', $t)));

        switch ($request->query('sort')) {
            case 'terlama':
                $query->orderBy('project_date', 'asc');
                break;
            case 'az':
                $query->orderByRaw("
                    REGEXP_REPLACE(name, '[0-9]+', '') ASC,
                    CAST(REGEXP_SUBSTR(name, '[0-9]+') AS UNSIGNED) ASC,
                    name ASC
                ");
                break;
            case 'tanggal':
                $query->orderBy('project_date', 'desc');
                break;
            default:
                $query->latest();
        }

        $projects = $query->paginate(9)->withQueryString();

        $categories = Category::orderBy('name')->get();
        $technologies = \App\Models\Technology::orderBy('name')->get();

        return view('projects', compact(
            'projects',
            'categories',
            'technologies'
        ));
    }


    public function show(Project $project)
    {
        abort_if($project->status !== 'published', 404);
        $project->load('category', 'technologies', 'images');

        return view('portofolio.project', compact('project'));
    }
}
