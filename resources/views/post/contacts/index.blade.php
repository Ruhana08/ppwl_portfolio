@extends('layouts.app')

@section('title', 'Messages')

@section('content')
<div class="px-4 py-8 max-w-7xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Messages</h1>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Nama</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Email</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Subjek</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Tanggal</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Status</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">
                    @forelse ($contacts as $contact)
                        <tr>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                {{ $contact->name }}
                            </td>

                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $contact->email }}
                            </td>

                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $contact->subject ?? '-' }}
                            </td>

                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $contact->created_at->format('d M Y, H:i') }}
                            </td>

                            <td class="px-6 py-4">
                                @if ($contact->is_read)
                                    <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-700">
                                        Sudah dibaca
                                    </span>
                                @else
                                    <span class="px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-700">
                                        Belum dibaca
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                <a href="{{ route('post.contacts.show', $contact) }}"
                                   class="text-blue-600 hover:text-blue-800 font-medium text-sm">
                                    Lihat
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                Belum ada pesan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4">
            {{ $contacts->links() }}
        </div>
    </div>
</div>
@endsection