@extends('post.layouts.app')

@section('header', 'Detail Pesan')

@section('content')
<div class="container mx-auto px-4 py-6">

    <div class="bg-white rounded-lg shadow-md p-6 max-w-2xl">

        <h1 class="text-2xl font-bold mb-4">
            {{ $contact->subject ?: 'Tanpa subjek' }}
        </h1>

        <div class="text-sm text-gray-600 space-y-1 mb-4">
            <p><span class="font-semibold">Dari:</span> {{ $contact->name }}</p>
            <p><span class="font-semibold">Email:</span> {{ $contact->email }}</p>
            <p><span class="font-semibold">Dikirim:</span> {{ $contact->created_at->format('d M Y H:i') }}</p>
        </div>

        <div class="border-t pt-4 text-gray-800 whitespace-pre-line">{{ $contact->message }}</div>

        <div class="mt-6">
            <a href="{{ route('post.contacts.index') }}"
               class="inline-block bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">
                Kembali
            </a>
        </div>

    </div>

</div>
@endsection