@extends('layouts.post-layout')

@section('title', 'Projects')

@section('content')

<div class="content">

    <h1>Daftar Project</h1>

    
    <div style="display: flex; justify-content: space-between;
                align-items: center; gap: 12px;
                flex-wrap: wrap; margin-bottom: 20px;">

        <form action="{{ route('post.projects.index') }}" method="GET"
            style="display: flex; gap: 8px; flex-wrap: wrap;">

            <a href="{{ route('post.projects.create') }}"
            style="padding: 8px 12px; background: #4b5563;
                    color: white; text-decoration: none; border-radius: 5px;">
                + Tambah Project
            </a>

            <input type="text" name="search"
                placeholder="Cari nama project..."
                value="{{ $keyword ?? '' }}"
                style="padding: 8px; border: 1px solid #ccc;">

            <input type="hidden" name="per_page"
                value="{{ $projects->perPage() }}">

            <select name="status" style="padding: 8px; border: 1px solid #ccc;">
                <option value="">Semua Status</option>
                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>
                    Draft
                </option>
                <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>
                    Published
                </option>
            </select>

            <select name="category_id" style="padding: 8px; border: 1px solid #ccc;">
                <option value="">Semua Kategori</option>

                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit">Cari</button>

            @if (!empty($keyword) || request('status') || request('category_id'))
                <a href="{{ route('post.projects.index') }}">Reset</a>
            @endif

        </form>

        <form action="{{ route('post.projects.index') }}" method="GET">

            <input type="hidden" name="search" value="{{ $keyword ?? '' }}">
            <input type="hidden" name="status" value="{{ request('status') }}">
            <input type="hidden" name="category_id" value="{{ request('category_id') }}">

            <label for="per_page">Data per halaman:</label>

            <select name="per_page" id="per_page" onchange="this.form.submit()">
                <option value="5" {{ $projects->perPage() == 5 ? 'selected' : '' }}>5</option>
                <option value="10" {{ $projects->perPage() == 10 ? 'selected' : '' }}>10</option>
                <option value="25" {{ $projects->perPage() == 25 ? 'selected' : '' }}>25</option>
            </select>

        </form>

    </div>

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">

            <thead>
                <tr style="background: #f3f4f6; text-align: left;">
                    <th style="padding: 12px; border: 1px solid #ddd;">No.</th>
                    <th style="padding: 12px; border: 1px solid #ddd;">Thumbnail</th>
                    <th style="padding: 12px; border: 1px solid #ddd;">Nama Project</th>
                    <th style="padding: 12px; border: 1px solid #ddd;">Kategori</th>
                    <th style="padding: 12px; border: 1px solid #ddd;">Deskripsi</th>
                    <th style="padding: 12px; border: 1px solid #ddd;">Status</th>
                    <th style="padding: 12px; border: 1px solid #ddd;">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($projects as $project)
                    <tr>
                        <td style="padding: 12px; border: 1px solid #ddd;">
                            {{ $projects->firstItem() + $loop->index }}
                        </td>

                        <td style="padding: 12px; border: 1px solid #ddd;">
                            @if ($project->thumbnail)
                                <img
                                    src="{{ asset('storage/' . $project->thumbnail) }}"
                                    alt="{{ $project->name }}"
                                    width="100"
                                    style="height: 70px; object-fit: cover; border-radius: 5px;"
                                >
                            @else
                                <span style="color: #94a3b8; font-size: 12px;">
                                    Belum ada thumbnail
                                </span>
                            @endif
                        </td>

                        <td style="padding: 12px; border: 1px solid #ddd;">
                            <strong>{{ $project->name }}</strong>

                            @if ($project->is_featured)
                                <div style="font-size: 11px; color: #d97706; margin-top: 4px;">
                                    ★ Project Unggulan
                                </div>
                            @endif
                        </td>

                        <td style="padding: 12px; border: 1px solid #ddd;">
                            {{ $project->category?->name ?? '-' }}
                        </td>

                        <td style="padding: 12px; border: 1px solid #ddd;">
                            {{ $project->short_description ?? $project->description ?? '-' }}
                        </td>

                        <td style="padding: 12px; border: 1px solid #ddd;">
                            @if ($project->status === 'published')
                                <span style="background: #dcfce7; color: #166534;
                                             padding: 5px 9px; border-radius: 5px;
                                             font-size: 12px;">
                                    Published
                                </span>
                            @else
                                <span style="background: #f1f5f9; color: #475569;
                                             padding: 5px 9px; border-radius: 5px;
                                             font-size: 12px;">
                                    Draft
                                </span>
                            @endif
                        </td>

                        <td style="padding: 12px; border: 1px solid #ddd;">
                            <div style="position: relative; display: inline-block;">
                                <details>
                                    <summary style="cursor: pointer; list-style: none;
                                                    font-size: 22px; font-weight: bold;
                                                    padding: 2px 10px;">
                                        ⋮
                                    </summary>

                                    <div style="position: absolute; right: 0; top: 30px;
                                                background: white; border: 1px solid #ddd;
                                                border-radius: 6px; min-width: 120px;
                                                padding: 6px; z-index: 10;
                                                box-shadow: 0 2px 8px rgba(0,0,0,0.12);">

                                        <a href="{{ route('post.projects.show', $project) }}"
                                           style="display: block; padding: 8px;
                                                  text-decoration: none; color: #333;">
                                            Detail
                                        </a>

                                        <a href="{{ route('post.projects.edit', $project) }}"
                                           style="display: block; padding: 8px;
                                                  text-decoration: none; color: #333;">
                                            Edit
                                        </a>

                                        <form action="{{ route('post.projects.destroy', $project) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus project ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    style="display: block; width: 100%;
                                                           text-align: left; padding: 8px;
                                                           border: none; background: white;
                                                           color: #dc2626; cursor: pointer;">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </details>
                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="7" style="padding: 16px; text-align: center;">
                            Project tidak ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <div style="margin-top: 16px;">
        Halaman: {{ $projects->currentPage() }} <br>
        Jumlah data: {{ $projects->total() }} <br>
        Data per halaman: {{ $projects->perPage() }}
    </div>

    <div style="margin-top: 16px;">
        {{ $projects->links() }}
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const dropdowns = document.querySelectorAll('td details');

    dropdowns.forEach(function (dropdown) {
        dropdown.addEventListener('toggle', function () {
            if (dropdown.open) {
                dropdowns.forEach(function (other) {
                    if (other !== dropdown) {
                        other.open = false;
                    }
                });
            }
        });
    });

    document.addEventListener('click', function (event) {
        dropdowns.forEach(function (dropdown) {
            if (!dropdown.contains(event.target)) {
                dropdown.open = false;
            }
        });
    });
});
</script>

@endsection