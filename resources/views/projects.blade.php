
@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

    <h1 class="text-3xl font-bold mb-6 text-gray-900">
        Daftar Project
    </h1>

    {{-- Form Search dan Filter --}}
    <form method="GET" action="{{ route('projects') }}"
        class="mb-6 flex flex-wrap gap-4 items-center">

        {{-- Search --}}
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari project..."
            class="border border-gray-300 rounded-md shadow-sm px-3 py-2 text-sm"
        >

        {{-- Filter Kategori --}}
        <select name="category"
            class="border border-gray-300 rounded-md shadow-sm px-3 py-2 text-sm">

            <option value="">Semua Kategori</option>

            @foreach ($categories as $c)
                <option value="{{ $c->slug }}"
                    @selected(request('category') === $c->slug)>
                    {{ $c->name }}
                </option>
            @endforeach
        </select>

        {{-- Filter Teknologi --}}
        <select name="technology"
            class="border border-gray-300 rounded-md shadow-sm px-3 py-2 text-sm">

            <option value="">Semua Teknologi</option>

            @foreach ($technologies as $technology)
                <option value="{{ $technology->id }}"
                    @selected(request('technology') == $technology->id)>
                    {{ $technology->name }}
                </option>
            @endforeach
        </select>

        {{-- Sorting --}}
        <select name="sort"
            class="border border-gray-300 rounded-md shadow-sm px-3 py-2 text-sm">

            <option value="">Urutkan: Terbaru</option>

            <option value="terlama"
                @selected(request('sort') === 'terlama')>
                Terlama
            </option>

            <option value="az"
                @selected(request('sort') === 'az')>
                A-Z (Nama)
            </option>

            <option value="tanggal"
                @selected(request('sort') === 'tanggal')>
                Tanggal Terbaru
            </option>
        </select>

        {{-- Tombol Cari --}}
        <button type="submit"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
            Cari
        </button>

        {{-- Reset --}}
        @if(request('search') || request('category') || request('sort') || request('technology'))
            <a href="{{ route('projects') }}"
                class="text-sm text-gray-500 hover:underline">
                Reset
            </a>
        @endif

    </form>

    {{-- Jumlah Hasil --}}
    <p class="text-sm text-gray-600 mb-4">
        Menampilkan {{ $projects->count() }} dari
        {{ $projects->total() }} project
    </p>

    {{-- Daftar Project --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">

        @forelse ($projects as $project)

            <div class="bg-white border rounded-lg overflow-hidden shadow-sm hover:shadow transition p-4">

                @if ($project->thumbnail)
                    <img
                        src="{{ asset('storage/' . $project->thumbnail) }}"
                        alt="{{ $project->name }}"
                        class="w-full h-48 object-cover rounded mb-4"
                    >
                @endif

                <h2 class="text-xl font-semibold mb-2">
                    <a href="{{ route('projects.show', $project) }}"
                        class="text-blue-600 hover:underline">
                        {{ $project->name }}
                    </a>
                </h2>

                <p class="text-gray-600 text-sm mb-4">
                    {{ $project->short_description }}
                </p>

                {{-- Teknologi Project --}}
                @if ($project->technologies->isNotEmpty())
                    <div class="flex flex-wrap gap-1 mb-2">
                        @foreach ($project->technologies as $tech)
                            <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded">
                                {{ $tech->name }}
                            </span>
                        @endforeach
                    </div>
                @endif

            </div>

        @empty

            <p class="text-gray-500 col-span-3">
                Tidak ada project yang cocok.
            </p>

        @endforelse

    </div>

    {{-- Pagination --}}
    <div>
        {{ $projects->links() }}
    </div>

</div>
@endsection
