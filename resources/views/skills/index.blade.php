@extends('post.layouts.app')

@section('header', 'Daftar Skill')

@section('content')
<div class="container mx-auto px-4 py-6">

    <h1 class="text-2xl font-bold mb-6">
        Daftar Skill
    </h1>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- Form tambah skill --}}
    <form method="POST" action="{{ route('post.skills.store') }}"
          class="bg-white rounded-lg shadow-md p-4 mb-6">
        @csrf

        <div class="flex flex-wrap items-start gap-3">
            <div class="flex-1 min-w-[220px]">
                <input type="text" name="name" value="{{ old('name') }}"
                       placeholder="Nama skill baru, contoh: Vue"
                       aria-label="Nama skill baru"
                       class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                @error('name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700">
                + Tambah Skill
            </button>
        </div>
    </form>

    <div class="bg-white rounded-lg shadow-md p-6">

        @forelse ($skills as $skill)
            <div class="flex justify-between items-center border-b py-3">

                <div>
                    <p class="font-semibold">{{ $skill->name }}</p>
                    <p class="text-sm text-gray-500">
                        Dipakai di {{ $skill->projects_count }} project
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('post.skills.edit', $skill) }}"
                       class="bg-yellow-500 text-white px-3 py-2 rounded text-sm hover:bg-yellow-600">
                        Edit
                    </a>

                    @if (auth()->user()->role === 'admin')
                        <form method="POST" action="{{ route('post.skills.destroy', $skill) }}"
                              onsubmit="return confirm('Hapus skill ini? Skill akan dilepas dari semua project.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="bg-red-600 text-white px-3 py-2 rounded text-sm hover:bg-red-700">
                                Hapus
                            </button>
                        </form>
                    @endif
                </div>

            </div>
        @empty
            <p class="text-gray-500">Belum ada skill. Tambahkan lewat form di atas.</p>
        @endforelse

    </div>

</div>
@endsection
