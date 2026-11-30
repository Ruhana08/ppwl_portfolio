@extends('layouts.app')

@section('title', 'Home')

@section('content')

    <div class="content">
        <h1><b>Welcome to My Portfolio</b></h1>
        <p>Halo, saya Ruhana. Selamat datang di portfolio saya.</p>

        <hr>

        <h2>Featured Projects</h2>

        @forelse ($projects as $project)
            <div>
                <h3>{{ $project->name }}</h3>
                <p>{{ $project->short_description }}</p>
                <p>Category: {{ $project->category?->name }}</p>
            </div>
        @empty
            <p>Belum ada project.</p>
        @endforelse

        <hr>

        <h2>My Skills</h2>

        @forelse ($skills as $skill)
            <div>
                <p>
                    {{ $skill->name }}
                    ({{ $skill->category?->name }})
                </p>
            </div>
        @empty
            <p>Belum ada skill.</p>
        @endforelse

        <hr>

        <h2>My Experiences</h2>

        @forelse ($experiences as $experience)
            <div>
                <h3>{{ $experience->position }} - {{ $experience->company }}</h3>
                <p>{{ $experience->description }}</p>
                <p>{{ $experience->start_date }} - {{ $experience->end_date ?? 'Sekarang' }}</p>
            </div>
        @empty
            <p>Belum ada experience.</p>
        @endforelse

        <hr>

        <h2>My Educations</h2>

        @forelse ($educations as $education)
            <div>
                <h3>{{ $education->degree }} - {{ $education->institution }}</h3>
                <p>{{ $education->field_of_study }}</p>
                <p>{{ $education->description }}</p>
                <p>{{ $education->start_date }} - {{ $education->end_date ?? 'Sekarang' }}</p>
            </div>
        @empty
            <p>Belum ada education.</p>
        @endforelse

    </div>

@endsection
