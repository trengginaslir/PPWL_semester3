
@extends('post.layouts.app')

@section('header', 'Lihat Project')

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4">

    <div class="bg-white p-6 rounded-lg shadow">

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        {{-- Informasi Project --}}
        <h1 class="text-2xl font-bold">
            {{ $project->title }}
        </h1>

        <small class="text-gray-500">
            Tanggal: {{ $project->created_at->format('d M Y') }}
            &middot; Kategori: {{ $project->category->name ?? 'Belum ada kategori' }}
        </small>

        @if ($project->thumbnail)
            <img
                src="{{ asset('storage/' . $project->thumbnail) }}"
                alt="{{ $project->title }}"
                class="w-full max-h-80 object-cover rounded-lg mt-4"
            >
        @endif

        <p class="mt-4 text-gray-700">
            {{ $project->description }}
        </p>

        {{-- Gallery Project --}}
        <div class="mt-10 border-t pt-6">

            @php
                $jumlah = $project->images->count();
                $persen = min(100, $jumlah / 10 * 100);
            @endphp

            <div class="flex items-center justify-between mb-3">
                <h2 class="text-xl font-semibold">Gallery Project</h2>
                <span class="text-sm text-gray-500">{{ $jumlah }} / 10 gambar</span>
            </div>

            <div class="w-full h-1.5 bg-gray-200 rounded-full mb-5">
                <div class="h-1.5 bg-blue-600 rounded-full" style="width: {{ $persen }}%"></div>
            </div>

            {{-- Upload gambar gallery (multiple) --}}
            <form action="{{ route('post.projects.images.store', $project) }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="mb-8 p-4 bg-gray-50 border border-dashed border-gray-300 rounded-lg">
                @csrf

                <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                    <input type="file" name="images[]" multiple accept="image/*"
                           class="flex-1 text-sm text-gray-600 file:mr-3 file:rounded file:border-0 file:bg-blue-50 file:px-3 file:py-2 file:text-sm file:font-medium file:text-blue-700 hover:file:bg-blue-100">

                    <button type="submit"
                            class="bg-blue-600 text-white px-4 py-2 rounded text-sm font-medium hover:bg-blue-700">
                        Upload
                    </button>
                </div>

                @foreach ($errors->get('images') as $message)
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @endforeach
                @foreach ($errors->get('images.*') as $messages)
                    @foreach ($messages as $message)
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @endforeach
                @endforeach

                <p class="text-xs text-gray-500 mt-2">
                    Format JPG, PNG, atau WEBP. Lebar minimal 800 px, maksimal 4 MB per gambar.
                </p>
            </form>

            @if ($jumlah > 0)

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

                    @foreach ($project->images as $image)

                        <div class="group relative bg-white border rounded-lg overflow-hidden shadow-sm hover:shadow-md transition">

                            {{-- Gambar Gallery --}}
                            <a href="{{ asset('storage/' . $image->image) }}" target="_blank">
                                <img
                                    src="{{ asset('storage/' . $image->image) }}"
                                    alt="{{ $image->caption ?: $project->title }}"
                                    class="w-full aspect-[4/3] object-cover"
                                >
                            </a>

                            {{-- Tombol Hapus Gambar --}}
                            <form
                                action="{{ route('post.projects.images.destroy', [$project, $image]) }}"
                                method="POST"
                                class="absolute top-2 right-2"
                                onsubmit="return confirm('Yakin ingin menghapus gambar ini?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    title="Hapus gambar"
                                    class="w-8 h-8 flex items-center justify-center rounded-full bg-black/60 text-white hover:bg-red-600 transition"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </form>

                            {{-- Form Edit Caption --}}
                            <form
                                action="{{ route('post.projects.images.update', [$project, $image]) }}"
                                method="POST"
                                class="p-3"
                            >
                                @csrf
                                @method('PUT')

                                <div class="flex gap-2">
                                    <input
                                        type="text"
                                        name="caption"
                                        value="{{ $image->caption }}"
                                        placeholder="Tulis caption..."
                                        class="flex-1 min-w-0 border rounded px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    >

                                    <button
                                        type="submit"
                                        class="bg-gray-800 text-white px-3 py-1.5 rounded text-sm hover:bg-gray-700"
                                    >
                                        Simpan
                                    </button>
                                </div>

                                @error('caption')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </form>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="text-center text-gray-500 py-10 border rounded-lg">
                    Belum ada gambar gallery.
                </div>

            @endif

        </div>

    </div>

    {{-- Tombol Kembali --}}
    <a
        href="{{ route('post.projects.index') }}"
        class="inline-block mt-4 text-sm text-indigo-600 hover:underline"
    >
        &larr; Kembali
    </a>

</div>
@endsection
