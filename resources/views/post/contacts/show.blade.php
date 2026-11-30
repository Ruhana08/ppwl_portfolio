@extends('layouts.app')

@section('title', 'Detail Pesan')

@section('content')
<div class="px-4 py-8 max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('post.contacts.index') }}"
           class="text-sm text-gray-600 hover:text-gray-900">
            &larr; Kembali ke Messages
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Detail Pesan</h1>

        <div class="space-y-4">
            <div>
                <p class="text-sm text-gray-500">Nama</p>
                <p class="font-medium text-gray-900">{{ $contact->name }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Email</p>
                <p class="font-medium text-gray-900">{{ $contact->email }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Subjek</p>
                <p class="font-medium text-gray-900">{{ $contact->subject ?? '-' }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Tanggal</p>
                <p class="font-medium text-gray-900">
                    {{ $contact->created_at->format('d M Y, H:i') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Isi Pesan</p>
                <div class="mt-2 p-4 bg-gray-50 rounded border border-gray-200 whitespace-pre-line">
                    {{ $contact->message }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection