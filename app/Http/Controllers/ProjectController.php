<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    
    public function index()
    {
        $keyword = request('search');
        $status = request('status');
        $categoryId = request('category_id');

        $perPage = (int) request('per_page', 10);

        // Membatasi pilihan data per halaman
        if (!in_array($perPage, [5, 10, 25])) {
            $perPage = 10;
        }

        $projects = Project::with('category')
            // Filter pencarian nama project
            ->when($keyword, function ($query, $keyword) {
                $query->where('name', 'like', '%' . $keyword . '%');
            })

            // Filter status
            ->when(in_array($status, ['draft', 'published']), function ($query) use ($status) {
                $query->where('status', $status);
            })

            // Filter kategori
            ->when($categoryId && is_numeric($categoryId), function ($query) use ($categoryId) {
                $query->where('category_id', $categoryId);
            })

            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('projects.index', compact(
            'projects',
            'categories',
            'keyword'
        ));
    }


    public function create()
    {
        return view('projects.create', [
            'categories' => Category::all(),
            'technologies' => Technology::all(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255|unique:projects,name',
            'category_id' => 'required|exists:categories,id',
            'short_description' => 'nullable|max:255',
            'description' => 'nullable',
            'status' => 'required|in:draft,published',
            'project_url' => 'nullable|url|max:255',
            'repository_url' => 'nullable|url|max:255',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048|dimensions:min_width=400,min_height=300',
            'technologies' => 'nullable|array',
            'technologies.*' => 'exists:technologies,id',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')
                ->store('projects/thumbnails', 'public');
        }

        $technologyIds = $validated['technologies'] ?? [];
        unset($validated['technologies']);

        $project = Project::create($validated);
        $project->technologies()->attach($technologyIds);

        Cache::forget('portfolio.featured');

        return redirect()->route('post.projects.index')
            ->with('success', 'Project berhasil ditambahkan.');
    }

    public function edit(Project $project)
    {
        $project->load('technologies');
        $categories = Category::all();
        $technologies = Technology::all();

        return view('projects.edit', compact('project', 'categories', 'technologies'));
    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'name' => 'required|max:255|unique:projects,name,' . $project->id,
            'category_id' => 'required|exists:categories,id',
            'short_description' => 'nullable|max:255',
            'description' => 'nullable',
            'status' => 'required|in:draft,published',
            'project_url' => 'nullable|url|max:255',
            'repository_url' => 'nullable|url|max:255',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048|dimensions:min_width=400,min_height=300',
            'technologies' => 'nullable|array',
            'technologies.*' => 'exists:technologies,id',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('thumbnail')) {
            if ($project->thumbnail) {
                Storage::disk('public')->delete($project->thumbnail);
            }
            $validated['thumbnail'] = $request->file('thumbnail')
                ->store('projects/thumbnails', 'public');
        }

        $technologyIds = $validated['technologies'] ?? [];
        unset($validated['technologies']);

        $project->update($validated);
        $project->technologies()->sync($technologyIds);

        Cache::forget('portfolio.featured');

        return redirect()->route('post.projects.index')->with('success', 'Project berhasil diperbarui.');
    }

    public function destroy(Project $project)
    {
        if ($project->thumbnail) {
            Storage::disk('public')->delete($project->thumbnail);
        }
        foreach ($project->images as $image) {
            Storage::disk('public')->delete($image->image);
        }
        $project->delete();

        Cache::forget('portfolio.featured');

        return redirect()->route('post.projects.index')->with('success', 'Project dihapus.');
    }
}
