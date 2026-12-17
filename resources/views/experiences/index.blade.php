@extends('post.layouts.app')

@section('header', 'Experiences')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-4">Experiences</h1>

    @if (session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('post.experiences.store') }}"
          class="bg-white p-4 rounded shadow mb-6 flex flex-wrap gap-2">
        @csrf
        <input name="position" placeholder="Posisi" value="{{ old('position') }}" class="border rounded px-2 py-1">
        <input name="company" placeholder="Perusahaan" value="{{ old('company') }}" class="border rounded px-2 py-1">
        <input name="start_year" type="number" placeholder="Tahun mulai" value="{{ old('start_year') }}" class="border rounded px-2 py-1">
        <input name="end_year" type="number" placeholder="Tahun selesai" value="{{ old('end_year') }}" class="border rounded px-2 py-1">
        <button type="submit" class="bg-indigo-600 text-white px-3 py-1 rounded">Tambah</button>
    </form>

    @foreach ($experiences as $item)
        <div class="bg-white p-4 rounded shadow mb-3">
            <form method="POST" action="{{ route('post.experiences.update', $item) }}" class="flex flex-wrap gap-2">
                @csrf
                @method('PUT')
                <input name="position" value="{{ $item->position }}" class="border rounded px-2 py-1">
                <input name="company" value="{{ $item->company }}" class="border rounded px-2 py-1">
                <input name="start_year" type="number" value="{{ $item->start_year }}" class="border rounded px-2 py-1">
                <input name="end_year" type="number" value="{{ $item->end_year }}" class="border rounded px-2 py-1">
                <button type="submit" class="bg-yellow-500 text-white px-3 py-1 rounded">Simpan</button>
            </form>

            <form method="POST" action="{{ route('post.experiences.destroy', $item) }}" class="mt-2"
                  onsubmit="return confirm('Hapus data ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-600 text-sm">Hapus</button>
            </form>
        </div>
    @endforeach
</div>
@endsection
