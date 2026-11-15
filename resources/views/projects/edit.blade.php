
@extends('layouts.post-layout')

@section('title', 'Edit Project')

@section('content')

<style>
    .edit-project-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 24px 0;
        font-family: 'Figtree', sans-serif;
        color: #1e293b;
    }

    .edit-project-container .content {
        width: 100%;
        background: #ffffff;
        padding: 36px;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        box-sizing: border-box;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
    }

    .edit-project-container .back-link {
        display: inline-block;
        margin-bottom: 22px;
        color: #64748b;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
    }

    .edit-project-container .back-link:hover {
        color: #2563eb;
    }

    .edit-project-container h1 {
        font-size: 26px;
        font-weight: 700;
        margin: 0 0 28px;
        color: #1e293b;
    }

    .edit-project-container .form-group {
        margin-bottom: 22px;
    }

    .edit-project-container label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 9px;
    }

    .edit-project-container input:not([type="checkbox"]),
    .edit-project-container textarea,
    .edit-project-container select {
        display: block;
        width: 100%;
        box-sizing: border-box;
        padding: 12px 14px;
        font-family: inherit;
        font-size: 14px;
        color: #1e293b;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .edit-project-container input:not([type="checkbox"]) {
        min-height: 44px;
    }

    .edit-project-container textarea {
        resize: vertical;
        line-height: 1.7;
    }

    .edit-project-container input:focus,
    .edit-project-container textarea:focus,
    .edit-project-container select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
    }

    .edit-project-container input[type="file"] {
        padding: 12px;
        border: 1px dashed #cbd5e1;
        background: #f8fafc;
    }

    .edit-project-container .error-message {
        display: block;
        margin-top: 7px;
        color: #dc2626;
        font-size: 12px;
    }

    .edit-project-container .error-list {
        padding: 14px 18px;
        margin-bottom: 24px;
        border: 1px solid #fecaca;
        border-radius: 8px;
        background: #fef2f2;
        color: #b91c1c;
        font-size: 13px;
    }

    .edit-project-container .error-list ul {
        margin: 8px 0 0;
        padding-left: 20px;
    }

    .edit-project-container .field-hint {
        margin-top: 7px;
        color: #94a3b8;
        font-size: 12px;
    }

    .edit-project-container .checkbox-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        padding: 14px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
    }

    .edit-project-container .checkbox-item {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0;
        font-size: 14px;
        font-weight: 400;
    }

    .edit-project-container .checkbox-item input {
        accent-color: #2563eb;
    }

    .edit-project-container .thumbnail-preview {
        max-width: 220px;
        max-height: 150px;
        object-fit: cover;
        border-radius: 8px;
        margin-bottom: 12px;
    }

    .edit-project-container .btn-add {
        display: inline-block;
        padding: 12px 22px;
        border: none;
        border-radius: 8px;
        background: #2563eb;
        color: #ffffff;
        font-family: inherit;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s;
    }

    .edit-project-container .btn-add:hover {
        background: #1d4ed8;
    }

    @media (max-width: 640px) {
        .edit-project-container {
            padding: 12px 0;
        }

        .edit-project-container .content {
            padding: 22px 18px;
        }

        .edit-project-container h1 {
            font-size: 22px;
        }

        .edit-project-container .btn-add {
            width: 100%;
        }

        .edit-project-container .checkbox-list {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="edit-project-container">
    <div class="content">

        <a href="{{ route('post.projects.index') }}" class="back-link">
            ← Kembali ke Project
        </a>

        <h1>Edit Project</h1>

        @if ($errors->any())
            <div class="error-list">
                <strong>Terdapat kesalahan input:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route('post.projects.update', $project) }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nama Project</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $project->name) }}"
                    required
                >
                @error('name')
                    <small class="error-message">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="category_id">Kategori Project</label>
                <select id="category_id" name="category_id" required>
                    <option value="">Pilih kategori</option>
                    @foreach ($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            {{ old('category_id', $project->category_id) == $category->id ? 'selected' : '' }}
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <small class="error-message">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="short_description">Deskripsi Singkat</label>
                <textarea
                    id="short_description"
                    name="short_description"
                    rows="3"
                    maxlength="255"
                >{{ old('short_description', $project->short_description) }}</textarea>
                @error('short_description')
                    <small class="error-message">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Deskripsi Lengkap</label>
                <textarea
                    id="description"
                    name="description"
                    rows="5"
                >{{ old('description', $project->description) }}</textarea>
                @error('description')
                    <small class="error-message">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="content">Detail Project</label>
                <textarea
                    id="content"
                    name="content"
                    rows="8"
                >{{ old('content', $project->content) }}</textarea>
                @error('content')
                    <small class="error-message">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Teknologi yang Digunakan</label>

                <div class="checkbox-list">
                    @forelse ($technologies as $technology)
                        <label class="checkbox-item">
                            <input
                                type="checkbox"
                                name="technologies[]"
                                value="{{ $technology->id }}"
                                {{ in_array(
                                    $technology->id,
                                    old('technologies', $project->technologies->pluck('id')->toArray())
                                ) ? 'checked' : '' }}
                            >
                            {{ $technology->name }}
                        </label>
                    @empty
                        <p class="field-hint">
                            Belum ada teknologi yang tersedia.
                        </p>
                    @endforelse
                </div>

                @error('technologies')
                    <small class="error-message">{{ $message }}</small>
                @enderror
                @error('technologies.*')
                    <small class="error-message">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="status">Status Project</label>
                <select id="status" name="status" required>
                    <option value="draft" {{ old('status', $project->status) == 'draft' ? 'selected' : '' }}>
                        Draft
                    </option>
                    <option value="published" {{ old('status', $project->status) == 'published' ? 'selected' : '' }}>
                        Published
                    </option>
                </select>
                @error('status')
                    <small class="error-message">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="project_date">Tanggal Project</label>
                <input
                    type="date"
                    id="project_date"
                    name="project_date"
                    value="{{ old('project_date', $project->project_date ? \Carbon\Carbon::parse($project->project_date)->format('Y-m-d') : '') }}"
                >
                @error('project_date')
                    <small class="error-message">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="project_url">URL Project</label>
                <input
                    type="url"
                    id="project_url"
                    name="project_url"
                    value="{{ old('project_url', $project->project_url) }}"
                    placeholder="https://contoh.com"
                >
                @error('project_url')
                    <small class="error-message">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="repository_url">URL Repository</label>
                <input
                    type="url"
                    id="repository_url"
                    name="repository_url"
                    value="{{ old('repository_url', $project->repository_url) }}"
                    placeholder="https://github.com/username/project"
                >
                @error('repository_url')
                    <small class="error-message">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="thumbnail">Thumbnail Project</label>

                @if ($project->thumbnail)
                    <img
                        src="{{ asset('storage/' . $project->thumbnail) }}"
                        alt="Thumbnail {{ $project->name }}"
                        class="thumbnail-preview"
                    >
                @endif

                <input
                    type="file"
                    id="thumbnail"
                    name="thumbnail"
                    accept="image/jpeg,image/png,image/webp"
                >

                <p class="field-hint">
                    Kosongkan jika tidak ingin mengganti thumbnail.
                    Format JPG, JPEG, PNG, atau WEBP. Maks 2MB, minimal 400x300 px.
                </p>

                @error('thumbnail')
                    <small class="error-message">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label class="checkbox-item">
                    <input
                        type="checkbox"
                        name="is_featured"
                        value="1"
                        {{ old('is_featured', $project->is_featured) ? 'checked' : '' }}
                    >
                    Jadikan project unggulan
                </label>
            </div>

            <button type="submit" class="btn-add">
                Update Project
            </button>

        </form>

    </div>
</div>

@endsection