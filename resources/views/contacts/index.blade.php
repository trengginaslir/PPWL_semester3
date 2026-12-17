@extends('post.layouts.app')

@section('header', 'Pesan Masuk')

@section('content')
<div class="container mx-auto px-4 py-6">

    <h1 class="text-2xl font-bold mb-6">
        Pesan Masuk
    </h1>

    <div class="bg-white rounded-lg shadow-md overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Subjek</th>
                    <th class="px-4 py-3">Waktu Kirim</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($contacts as $contact)
                    <tr class="border-t {{ $contact->is_read ? '' : 'bg-blue-50 font-semibold' }}">
                        <td class="px-4 py-3">{{ $contact->name }}</td>
                        <td class="px-4 py-3">{{ $contact->email }}</td>
                        <td class="px-4 py-3">{{ $contact->subject ?: '-' }}</td>
                        <td class="px-4 py-3">{{ $contact->created_at->format('d M Y H:i') }}</td>
                        <td class="px-4 py-3">
                            @if ($contact->is_read)
                                <span class="text-xs px-2 py-1 rounded bg-gray-200 text-gray-700">Sudah dibaca</span>
                            @else
                                <span class="text-xs px-2 py-1 rounded bg-red-100 text-red-700">Belum dibaca</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <a href="{{ route('post.contacts.show', $contact) }}"
                               class="bg-blue-600 text-white px-3 py-2 rounded text-sm hover:bg-blue-700">
                                Buka
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                            Belum ada pesan masuk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $contacts->links('pagination::tailwind') }}
    </div>

</div>
@endsection