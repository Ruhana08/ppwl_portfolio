@extends('layouts.post-layout')

@section('title', $project->name)

@section('content')

<div style="max-width: 1100px; margin: 0 auto; padding: 24px; color: #1f2937;">

    <a href="{{ route('projects.public.index') }}"
       style="color: #6b7280; text-decoration: none;">
        ← Kembali ke Projects
    </a>

    <h1 style="font-size: 28px; font-weight: bold; margin: 24px 0 12px;">
        {{ $project->name }}
    </h1>

    <p style="color: #6b7280; margin-bottom: 20px;">
        {{ $project->short_description ?? $project->description }}
    </p>

    <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 20px;">

        <span style="background: #f3f4f6; padding: 7px 12px; border-radius: 6px; font-size: 13px;">
            Kategori: {{ $project->category?->name ?? '-' }}
        </span>

        @if ($project->project_date)
            <span style="background: #f3f4f6; padding: 7px 12px; border-radius: 6px; font-size: 13px;">
                Tanggal:
                {{ \Carbon\Carbon::parse($project->project_date)->format('d-m-Y') }}
            </span>
        @endif

    </div>

    @if ($project->thumbnail)
        <img
            src="{{ asset('storage/' . $project->thumbnail) }}"
            alt="{{ $project->name }}"
            style="width: 100%; max-height: 450px; object-fit: cover; border-radius: 10px; margin-bottom: 24px;"
        >
    @endif

    @if ($project->technologies->isNotEmpty())
        <h2 style="font-size: 19px; font-weight: bold; margin-bottom: 12px;">
            Teknologi yang Digunakan
        </h2>

        <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 25px;">
            @foreach ($project->technologies as $technology)
                <span style="background: #eff6ff; color: #2563eb; padding: 7px 12px; border-radius: 6px; font-size: 13px;">
                    {{ $technology->name }}
                </span>
            @endforeach
        </div>
    @endif

    @if ($project->project_url || $project->repository_url)
        <div style="display: flex; gap: 15px; flex-wrap: wrap; margin-bottom: 25px;">
            @if ($project->project_url)
                <a href="{{ $project->project_url }}"
                   target="_blank"
                   rel="noopener noreferrer">
                    Lihat Project
                </a>
            @endif

            @if ($project->repository_url)
                <a href="{{ $project->repository_url }}"
                   target="_blank"
                   rel="noopener noreferrer">
                    Lihat Repository
                </a>
            @endif
        </div>
    @endif

    @if ($project->description)
        <h2 style="font-size: 22px; font-weight: bold; margin-bottom: 12px;">
            Deskripsi Project
        </h2>

        <div style="line-height: 1.8; margin-bottom: 25px; color: #475569;">
            {!! nl2br(e($project->description)) !!}
        </div>
    @endif

    @if ($project->content)
        <h2 style="font-size: 22px; font-weight: bold; margin-bottom: 12px;">
            Detail Project
        </h2>

        <div style="line-height: 1.8; margin-bottom: 30px; color: #475569;">
            {!! nl2br(e($project->content)) !!}
        </div>
    @endif

    <h2 style="font-size: 22px; font-weight: bold; margin-bottom: 16px;">
        Gallery Project
    </h2>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px;">

        @forelse ($project->images as $image)

            <div style="border: 1px solid #e5e7eb; border-radius: 10px; overflow: hidden;">

                <img
                    src="{{ asset('storage/' . $image->image) }}"
                    alt="Gallery {{ $project->name }}"
                    style="width: 100%; height: 200px; object-fit: cover;"
                >

                @if ($image->caption)
                    <p style="padding: 12px; color: #4b5563; margin: 0;">
                        {{ $image->caption }}
                    </p>
                @endif

            </div>

        @empty

            <p>Belum ada gambar gallery.</p>

        @endforelse

    </div>

</div>

@endsection
