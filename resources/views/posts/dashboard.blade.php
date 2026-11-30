@extends('layouts.app')

@section('content')

<style>
    .admin-dashboard {
        max-width: 1280px;
        margin: 0 auto;
        padding: 32px 24px;
        color: #1f2937;
    }

    .dashboard-title {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 28px;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 24px;
    }

    .dashboard-grid-secondary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 30px;
    }

    .dashboard-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 22px;
        min-height: 115px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.04);
        transition: box-shadow 0.2s, transform 0.2s;
    }

    .dashboard-card:hover {
        box-shadow: 0 5px 12px rgba(0, 0, 0, 0.07);
        transform: translateY(-2px);
    }

    .dashboard-card-label {
        font-size: 12px;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 12px;
    }

    .dashboard-card-value {
        font-size: 30px;
        font-weight: 700;
        line-height: 1;
    }

    .stat-blue { color: #2563eb; }
    .stat-green { color: #059669; }
    .stat-gray { color: #374151; }
    .stat-orange { color: #d97706; }
    .stat-teal { color: #0f766e; }
    .stat-purple { color: #7c3aed; }
    .queue-failed { color: #dc2626; font-weight: 600; }
    .queue-ok { font-weight: 600; }

    .dashboard-table-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 24px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.04);
    }

    .dashboard-table-title {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 20px;
        color: #111827;
    }

    .dashboard-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .dashboard-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    .dashboard-table thead {
        background: #f9fafb;
    }

    .dashboard-table th {
        padding: 13px 16px;
        text-align: left;
        color: #4b5563;
        font-weight: 600;
        border-bottom: 1px solid #e5e7eb;
        white-space: nowrap;
    }

    .dashboard-table td {
        padding: 12px 16px;
        border-bottom: 1px solid #f1f5f9;
        color: #374151;
    }

    .dashboard-table tbody tr:hover {
        background: #f9fafb;
    }

    .dashboard-table tbody tr:last-child td {
        border-bottom: none;
    }

    .skill-number {
        color: #9ca3af !important;
        font-size: 12px;
    }

    .skill-category {
        font-weight: 500;
    }

    .skill-name {
        color: #111827 !important;
    }

    .dashboard-edit-button {
        display: inline-block;
        background: #2563eb;
        color: white !important;
        padding: 6px 13px;
        border-radius: 5px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: background 0.2s;
    }

    .dashboard-edit-button:hover {
        background: #1d4ed8;
    }

    .dashboard-empty {
        padding: 35px 16px !important;
        text-align: center;
        color: #9ca3af !important;
    }

    .dashboard-success {
        margin-bottom: 22px;
        padding: 13px 16px;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #047857;
        border-radius: 7px;
        font-size: 14px;
    }

    @media (max-width: 900px) {
        .dashboard-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .dashboard-grid-secondary {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 560px) {
        .admin-dashboard {
            padding: 24px 14px;
        }

        .dashboard-title {
            font-size: 23px;
        }

        .dashboard-grid,
        .dashboard-grid-secondary {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .dashboard-card {
            min-height: 100px;
        }

        .dashboard-table-card {
            padding: 16px;
        }

        .dashboard-table {
            min-width: 550px;
        }
    }
</style>

<div class="admin-dashboard">

    <h1 class="dashboard-title">Dashboard Admin</h1>

    @if (session('success'))
        <div class="dashboard-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Statistik utama --}}
    <div class="dashboard-grid">

        <div class="dashboard-card">
            <div class="dashboard-card-label">Total Projects</div>
            <div class="dashboard-card-value stat-blue">
                {{ $totalProjects }}
            </div>
        </div>

        <div class="dashboard-card">
            <div class="dashboard-card-label">Total Posts</div>
            <div class="dashboard-card-value stat-green">
                {{ $totalPosts }}
            </div>
        </div>

        <div class="dashboard-card">
            <div class="dashboard-card-label">Published Posts</div>
            <div class="dashboard-card-value stat-gray">
                {{ $publishedPosts }}
            </div>
        </div>

        <div class="dashboard-card">
            <div class="dashboard-card-label">Draft Posts</div>
            <div class="dashboard-card-value stat-orange">
                {{ $draftPosts }}
            </div>
        </div>

        <div class="dashboard-card">
            <div class="dashboard-card-label">Total Messages</div>
            <div class="dashboard-card-value stat-teal">
                {{ $totalMessages }}
            </div>
        </div>

        <div class="dashboard-card">
            <div class="dashboard-card-label">Unread Messages</div>
            <div class="dashboard-card-value stat-orange">
                {{ $unreadMessages }}
            </div>
        </div>

    </div>


    {{-- Tabel Skill --}}
    <div class="dashboard-table-card">

        <h2 class="dashboard-table-title">
            Skill Teratas Berdasarkan Kategori
        </h2>

        <div class="dashboard-table-wrapper">
            <table class="dashboard-table">

                <thead>
                    <tr>
                        <th style="width: 80px;">No.</th>
                        <th>Kategori</th>
                        <th>Skill</th>
                        <th style="width: 110px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @php
                        $hasSkills = false;
                    @endphp

                    @foreach ($topCategories as $catIndex => $cat)
                        @foreach ($cat->skills as $skillIndex => $skill)

                            @php
                                $hasSkills = true;
                            @endphp

                            <tr>
                                <td class="skill-number">
                                    {{ ($catIndex + 1) . '.' . ($skillIndex + 1) }}
                                </td>

                                <td class="skill-category">
                                    {{ $cat->name }}
                                </td>

                                <td class="skill-name">
                                    {{ $skill->name }}
                                </td>

                                <td>
                                    <a href="{{ route('post.skills.edit', $skill) }}"
                                       class="dashboard-edit-button">
                                        Edit
                                    </a>
                                </td>
                            </tr>

                        @endforeach
                    @endforeach

                    @if (!$hasSkills)
                        <tr>
                            <td colspan="4" class="dashboard-empty">
                                Belum ada skill yang ditambahkan.
                            </td>
                        </tr>
                    @endif

                </tbody>

            </table>
        </div>

    </div>
        {{-- Cache Status --}}
    <div class="dashboard-table-card" style="margin-top: 24px;">

        <h2 class="dashboard-table-title">Status Cache Portfolio</h2>

        <div style="margin-bottom: 20px;">
            @foreach ($cacheStatus as $key => $item)
                <p style="margin-bottom: 8px;">
                    <strong>{{ $item['label'] }}</strong>
                    <code style="color: #6b7280;">({{ $key }})</code>:
                    @if ($item['active'])
                        <span style="color: #059669; font-weight: 600;">Tersimpan</span>
                    @else
                        <span style="color: #6b7280; font-weight: 600;">Kosong</span>
                    @endif
                </p>
            @endforeach
        </div>

        <form action="{{ route('dashboard.clear-cache') }}" method="POST">
            @csrf
            <button type="submit" class="dashboard-edit-button"
                style="border: none; cursor: pointer; padding: 10px 16px;">
                Bersihkan Cache
            </button>
        </form>

    </div>

    {{-- Queue Status --}}
    <div class="dashboard-table-card" style="margin-top: 24px;">

        <h2 class="dashboard-table-title">Status Queue</h2>

        <p style="margin-bottom: 8px;">
            <strong>Job pending:</strong>
            <span style="font-weight: 600;">{{ $pendingJobs }}</span>
        </p>
        <p>
            <strong>Job gagal (failed):</strong>
            <span class="{{ $failedJobs > 0 ? 'queue-failed' : 'queue-ok' }}">{{ $failedJobs }}</span>
        </p>

    </div>

</div>

@endsection
