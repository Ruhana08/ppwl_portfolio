
@extends('layouts.post-layout')

@section('title', $project->name)

@section('content')

<div style="margin-bottom: 20px;">
    <a href="{{ route('post.projects.index') }}"
       style="display: inline-block;
              padding: 10px 16px;
              background: #6b7280;
              color: white;
              text-decoration: none;
              border-radius: 5px;">
        ← Kembali ke Daftar Project
    </a>
</div>

<style>
    .detail-page {
        max-width: 1100px;
        margin: 0 auto;
        padding: 24px;
        color: #1f2937;
    }

    .detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 28px;
        gap: 16px;
        flex-wrap: wrap;
    }

    .back-link {
        color: #64748b;
        text-decoration: none;
        font-size: 14px;
    }

    .back-link:hover {
        color: #2563eb;
    }

    .project-heading h1 {
        font-size: 30px;
        font-weight: 700;
        margin: 12px 0 8px;
    }

    .project-heading p {
        color: #64748b;
        margin: 0;
    }

    .detail-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 26px;
        margin-bottom: 24px;
        box-shadow: 0 2px 8px rgba(0,0,0,.03);
    }

    .detail-card h2 {
        font-size: 19px;
        font-weight: 700;
        margin: 0 0 18px;
    }

    .project-content {
        line-height: 1.8;
        color: #475569;
        white-space: pre-line;
    }

    .main-image {
        width: 100%;
        max-height: 420px;
        object-fit: cover;
        border-radius: 12px;
        margin-top: 20px;
    }

    .project-info {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 20px;
    }

    .info-item {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 12px;
    }

    .info-item strong {
        display: block;
        font-size: 12px;
        color: #64748b;
        margin-bottom: 5px;
    }

    .info-item span {
        color: #1f2937;
        font-size: 14px;
    }

    .technology-list {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 8px;
    }

    .technology-tag {
        background: #eff6ff;
        color: #2563eb;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 12px;
    }

    .upload-form {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }

    .upload-form input {
        max-width: 100%;
        padding: 10px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
    }

    .btn-primary, .btn-edit, .btn-delete,
    .btn-gallery-delete, .btn-caption {
        border: none;
        border-radius: 8px;
        padding: 10px 16px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        display: inline-block;
    }

    .btn-primary {
        background: #2563eb;
        color: white;
    }

    .btn-edit {
        background: #eff6ff;
        color: #2563eb;
    }

    .btn-delete, .btn-gallery-delete {
        background: #fef2f2;
        color: #dc2626;
    }

    .btn-caption {
        background: #eff6ff;
        color: #2563eb;
    }

    .gallery {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(190px, 1fr));
        gap: 18px;
    }

    .gallery-item {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        overflow: hidden;
        background: white;
    }

    .gallery-caption {
        padding: 10px 12px;
        margin: 0;
        color: #4b5563;
        font-size: 13px;
        line-height: 1.5;
        background: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
    }

    .gallery-item img {
        width: 100%;
        height: 160px;
        object-fit: cover;
        display: block;
    }

    .gallery-item form {
        padding: 10px;
    }

    .caption-input {
        width: 100%;
        padding: 9px;
        border: 1px solid #d1d5db;
        border-radius: 7px;
        margin-bottom: 8px;
        font-size: 13px;
    }

    .caption-form {
        text-align: left;
    }

    .empty-gallery {
        color: #94a3b8;
        padding: 20px 0;
    }

    .project-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        flex-wrap: wrap;
    }

    @media (max-width: 600px) {
        .detail-page {
            padding: 14px;
        }

        .detail-card {
            padding: 18px;
        }

        .project-heading h1 {
            font-size: 24px;
        }
    }
</style>

<div class="detail-page">

    <div class="detail-header">
        <div class="project-heading">
            <h1>{{ $project->name }}</h1>
            <p>{{ $project->short_description ?? $project->description }}</p>
        </div>
    </div>

    <div class="detail-card">
        <h2>Informasi Project</h2>

        <div class="project-info">
            <div class="info-item">
                <strong>Kategori</strong>
                <span>{{ $project->category?->name ?? '-' }}</span>
            </div>

            <div class="info-item">
                <strong>Status</strong>
                <span>{{ ucfirst($project->status) }}</span>
            </div>

            <div class="info-item">
                <strong>Tanggal Project</strong>
                <span>
                    {{ $project->project_date
                        ? \Carbon\Carbon::parse($project->project_date)->format('d-m-Y')
                        : '-' }}
                </span>
            </div>

            <div class="info-item">
                <strong>Featured</strong>
                <span>{{ $project->is_featured ? 'Ya' : 'Tidak' }}</span>
            </div>
        </div>

        @if ($project->technologies->isNotEmpty())
            <h3 style="font-size: 15px; font-weight: 700; margin-bottom: 8px;">
                Teknologi
            </h3>

            <div class="technology-list">
                @foreach ($project->technologies as $technology)
                    <span class="technology-tag">
                        {{ $technology->name }}
                    </span>
                @endforeach
            </div>
        @endif

        @if ($project->project_url || $project->repository_url)
            <div style="margin-top: 20px; display: flex; gap: 16px; flex-wrap: wrap;">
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
                        Repository
                    </a>
                @endif
            </div>
        @endif

        <hr style="margin: 24px 0; border-color: #e5e7eb;">

        <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 12px;">
            Deskripsi
        </h3>

        <div class="project-content">
            {{ $project->description }}
        </div>

        @if ($project->content)
            <h3 style="font-size: 16px; font-weight: 700; margin: 20px 0 12px;">
                Detail Project
            </h3>

            <div class="project-content">
                {{ $project->content }}
            </div>
        @endif

        @if ($project->thumbnail)
            <img
                src="{{ asset('storage/' . $project->thumbnail) }}"
                alt="{{ $project->name }}"
                class="main-image"
            >
        @endif
    </div>

    <div class="detail-card">
        <h2>Gallery Project</h2>

        <form
            action="{{ route('post.projects.gallery.store', $project) }}"
            method="POST"
            enctype="multipart/form-data"
            class="upload-form"
        >
            @csrf

            <input
                type="file"
                name="images[]"
                id="images"
                multiple
                accept="image/*"
                required
            >

            <button type="submit" class="btn-primary">
                + Upload Gallery
            </button>
        </form>

        @if ($errors->any())
            <div style="color: #dc2626; margin-bottom: 15px;">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="gallery">
            @forelse ($project->images as $image)
                <div class="gallery-item">

                    <img
                        src="{{ asset('storage/' . $image->image) }}"
                        alt="Gallery {{ $project->name }}"
                    >

                    <form
                        action="{{ route('post.projects.gallery.caption', [$project, $image]) }}"
                        method="POST"
                        style="margin-top: 8px;"
                    >
                        @csrf
                        @method('PUT')

                        <input
                            type="text"
                            name="caption"
                            value="{{ old('caption', $image->caption) }}"
                            placeholder="Tulis caption..."
                            style="width: 100%; font-size: 12px; padding: 6px; border: 1px solid #d1d5db; border-radius: 6px; margin-bottom: 6px; box-sizing: border-box;"
                        >

                        <button type="submit" class="btn-primary" style="width: 100%; font-size: 12px; padding: 5px; margin-bottom: 6px;">
                            Simpan Caption
                        </button>
                    </form>

                    <form
                        action="{{ route('post.projects.gallery.destroy', [$project, $image]) }}"
                        method="POST"
                        onsubmit="return confirm('Hapus gambar ini?')"
                    >
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn-gallery-delete" style="width: 100%; font-size: 12px; padding: 5px;">
                            Hapus Gambar
                        </button>
                    </form>

                </div>
            @empty
                <p class="empty-gallery">Belum ada gambar gallery.</p>
            @endforelse
        </div>
    </div>

    <div class="detail-card">
        <div class="project-actions">
            <a href="{{ route('post.projects.edit', $project) }}" class="btn-edit">
                Edit Project
            </a>

            <form
                action="{{ route('post.projects.destroy', $project) }}"
                method="POST"
                onsubmit="return confirm('Apakah kamu yakin ingin menghapus project ini?')"
            >
                @csrf
                @method('DELETE')

                <button type="submit" class="btn-delete">
                    Hapus Project
                </button>
            </form>
        </div>
    </div>

</div>

@endsection
