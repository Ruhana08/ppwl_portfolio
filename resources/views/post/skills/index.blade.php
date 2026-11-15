@extends('layouts.post-layout')

@section('title', 'Daftar Skills')

@section('content')

<div style="max-width: 1100px; margin: 0 auto; padding: 24px;">

    <h1 style="font-size: 28px; font-weight: bold; margin-bottom: 24px;">
        Daftar Skills
    </h1>

    @foreach ($categories as $category)

        <div style="margin-bottom: 30px;">

            <h2 style="font-size: 20px; font-weight: bold; margin-bottom: 12px;">
                {{ $category->name }}
            </h2>

            <div style="display: flex; flex-wrap: wrap; gap: 12px;">

                @forelse ($category->skills as $skill)

                    <div style="
                        background: #f3f4f6;
                        padding: 12px 20px;
                        border-radius: 8px;
                        color: #374151;
                        font-weight: 500;
                    ">
                        {{ $skill->name }}
                    </div>

                @empty

                    <p>Belum ada skill dalam kategori ini.</p>

                @endforelse

            </div>

        </div>

    @endforeach

</div>

@endsection