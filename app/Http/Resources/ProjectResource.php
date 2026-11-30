<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return[
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'short_description' => $this->short_description,
            'description' => $this->description,
            'project_date' => $this->project_date,
            'thumbnail' => $this->thumbnail
                ? asset('storage/' . $this->thumbnail)
                : null,
            'project_url' => $this->project_url,
            'repository_url' => $this->repository_url,
            'category' => $this->category?->name,
            'technologies' => $this->technologies->pluck('name'),
        ];
    }
}
