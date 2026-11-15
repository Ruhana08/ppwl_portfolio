@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <div class="bg-white p-6 rounded-lg shadow-md mb-6">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $project->name }}</h1>

        @if ($project->category)
            <div class="text-sm text-gray-500 mb-4">
                Kategori: <span class="font-medium text-gray-700">{{ $project->category->name }}</span>
            </div>
        @endif

        @if ($project->thumbnail)
            <div class="mb-6">
                <img src="{{ asset('storage/' . $project->thumbnail) }}"
                     alt="{{ $project->name }}"
                     class="max-w-md w-full h-auto rounded-lg shadow">
            </div>
        @endif

        @if ($project->short_description)
            <p class="text-gray-700 font-medium mb-4">{{ $project->short_description }}</p>
        @endif

        @if ($project->description)
            <div class="text-gray-600 mb-6 whitespace-pre-line">{{ $project->description }}</div>
        @endif

        @if ($project->technologies->isNotEmpty())
            <div class="mb-6">
                <h3 class="text-sm font-semibold text-gray-700 mb-2">Teknologi:</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach ($project->technologies as $tech)
                        <span class="bg-blue-100 text-blue-800 text-xs px-3 py-1 rounded-full">
                            {{ $tech->name }}
                        </span>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="flex gap-4">
            @if ($project->project_url)
                <a href="{{ $project->project_url }}" target="_blank" class="text-blue-600 hover:underline text-sm font-medium">
                    Kunjungi Website →
                </a>
            @endif

            @if ($project->repository_url)
                <a href="{{ $project->repository_url }}" target="_blank" class="text-gray-700 hover:underline text-sm font-medium">
                    Lihat Repository GitHub →
                </a>
            @endif
        </div>
    </div>

    @if ($project->images->isNotEmpty())
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Gallery Project</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                @foreach ($project->images as $img)
                    <div class="border rounded-lg overflow-hidden p-2">
                        <img src="{{ asset('storage/' . $img->image) }}"
                             alt="{{ $img->caption ?: $project->name }}"
                             class="w-full h-40 object-cover rounded mb-2">
                        @if ($img->caption)
                            <p class="text-xs text-gray-500 text-center">{{ $img->caption }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
