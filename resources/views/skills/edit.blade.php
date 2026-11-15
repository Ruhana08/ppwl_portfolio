@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-lg shadow-sm border p-6">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Edit Skill</h1>
            <p class="text-sm text-gray-500 mt-1">Perbarui informasi skill dan kategori yang sesuai.</p>
        </div>

        <form method="POST" action="{{ route('post.skills.update', $skill) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Skill</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $skill->name) }}"
                    placeholder="Masukkan nama skill"
                    required
                    class="w-full border-gray-300 rounded-md shadow-sm px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror"
                >
                @error('name')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Kategori Skill</label>
                <select
                    id="category_id"
                    name="category_id"
                    required
                    class="w-full border-gray-300 rounded-md shadow-sm px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500 @error('category_id') border-red-500 @enderror"
                >
                    <option value="">Pilih Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('category_id', $skill->category_id) == $cat->id)>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3">
                <button
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-md text-sm transition"
                >
                    Simpan Perubahan
                </button>
                <a
                    href="{{ route('post.dashboard.index') }}"
                    class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium px-4 py-2 rounded-md text-sm transition"
                >
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
