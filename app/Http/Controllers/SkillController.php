<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;   

class SkillController extends Controller
{
    public function edit(Skill $skill)
    {
        $categories = Category::orderBy('name')->get();
        return view('skills.edit', compact('skill', 'categories'));
    }

    public function update(Request $request, Skill $skill)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
        ]);

        $skill->update($validated);

        Cache::forget('portfolio.skills');

        return redirect()->route('post.dashboard.index')
        ->with('success', 'Skill berhasil diperbarui!');
    }
}
