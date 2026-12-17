@extends('portfolio.layout')

@section('title', 'Projects - Portfolio')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Project</h1>
        <p class="mt-2 text-slate-600">{{ $projects->total() }} project ditemukan</p>
    </div>

    {{-- Form search + filter + sort (method GET) --}}
    <form method="GET" action="{{ route('projects') }}"
          class="mb-8 grid gap-3 rounded-2xl bg-white p-4 ring-1 ring-slate-200 sm:grid-cols-2 lg:grid-cols-4">

        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Cari project..."
               aria-label="Cari project"
               class="w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500 sm:col-span-2 lg:col-span-4">

        <select name="category" aria-label="Kategori"
                class="w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            <option value="">Semua kategori</option>
            @foreach ($categories as $c)
                <option value="{{ $c->slug }}" @selected(request('category') === $c->slug)>{{ $c->name }}</option>
            @endforeach
        </select>

        <select name="technology" aria-label="Technology"
                class="w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            <option value="">Semua technology</option>
            @foreach ($technologies as $t)
                <option value="{{ $t->slug }}" @selected(request('technology') === $t->slug)>{{ $t->name }}</option>
            @endforeach
        </select>

        <select name="sort" aria-label="Urutkan"
                class="w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            <option value="terbaru" @selected(request('sort', 'terbaru') === 'terbaru')>Terbaru</option>
            <option value="terlama" @selected(request('sort') === 'terlama')>Terlama</option>
            <option value="az" @selected(in_array(request('sort'), ['az', 'judul']))>Judul A-Z</option>
            <option value="tanggal" @selected(request('sort') === 'tanggal')>Tanggal project</option>
        </select>

        <div class="flex items-center gap-3">
            <button type="submit"
                    class="rounded-xl bg-slate-900 px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-700">
                Cari
            </button>

            @if (request()->hasAny(['search', 'category', 'technology', 'sort']))
                <a href="{{ route('projects') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">Reset</a>
            @endif
        </div>
    </form>

    @if ($projects->isNotEmpty())
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($projects as $project)
                @include('portfolio._project-card', ['project' => $project])
            @endforeach
        </div>
    @else
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500">
            Tidak ada project yang cocok. Coba kata kunci lain atau klik Reset.
        </div>
    @endif

    <div class="mt-10">
        {{ $projects->links('pagination::tailwind') }}
    </div>
@endsection
