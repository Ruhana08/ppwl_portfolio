<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ProjectGalleryController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $currentImages = $project->images()->count();
        $remainingSlots = 10 - $currentImages;

        if ($remainingSlots <= 0) {
            throw ValidationException::withMessages([
                'images' => 'Gallery project ini sudah mencapai batas maksimal 10 gambar.',
            ]);
        }

        $request->validate([
            'images' => 'required|array|max:' . $remainingSlots,
            'images.*' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        foreach ($request->file('images') as $file) {
            $project->images()->create([
                'image' => $file->store('projects/gallery', 'public'),
            ]);
        }

        return back()->with('success', 'Gambar gallery berhasil diupload.');
    }

    public function updateCaption(Request $request, Project $project, ProjectImage $image)
    {
        abort_if($image->project_id !== $project->id, 404);

        $validated = $request->validate([
            'caption' => 'nullable|string|max:255',
        ]);

        $image->update([
            'caption' => $validated['caption'] ?? null,
        ]);

        return back()->with('success', 'Caption berhasil diperbarui.');
    }

    public function destroy(Project $project, ProjectImage $image)
    {
        abort_if($image->project_id !== $project->id, 404);

        Storage::disk('public')->delete($image->image);
        $image->delete();

        return back()->with('success', 'Gambar berhasil dihapus.');
    }
}
