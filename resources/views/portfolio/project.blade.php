@extends('portfolio.layout')

@section('title', $project->title . ' - Portfolio')
@section('meta_description', $project->short_description ?: Str::limit($project->description, 150))

@section('content')
    <a href="{{ route('projects') }}" class="inline-flex items-center gap-1 text-sm font-medium text-slate-600 hover:text-indigo-700">
        &larr; Kembali ke project
    </a>

    <article class="mt-6">
        @if ($project->thumbnail)
            <img src="{{ asset('storage/' . $project->thumbnail) }}"
                 alt="{{ $project->title }}"
                 class="aspect-[16/8] w-full rounded-3xl object-cover ring-1 ring-slate-200">
        @endif

        <div class="mx-auto mt-8 max-w-3xl">
            <div class="flex flex-wrap items-center gap-2 text-sm">
                <span class="rounded-full bg-indigo-50 px-3 py-1 font-medium text-indigo-700">
                    {{ $project->category->name ?? 'Belum ada kategori' }}
                </span>
                <span class="text-slate-500">{{ ($project->project_date ?? $project->created_at)->format('d M Y') }}</span>
            </div>

            <h1 class="mt-4 text-3xl font-extrabold leading-tight tracking-tight text-slate-900 sm:text-5xl">
                {{ $project->title }}
            </h1>

            @if ($project->short_description)
                <p class="mt-4 text-lg leading-relaxed text-slate-600">{{ $project->short_description }}</p>
            @endif

            <div class="mt-8 whitespace-pre-line leading-relaxed text-slate-700">{{ $project->description }}</div>

            @if ($project->technologies->isNotEmpty())
                <div class="mt-8 flex flex-wrap gap-2">
                    @foreach ($project->technologies as $tech)
                        <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-sm font-medium text-slate-700">{{ $tech->name }}</span>
                    @endforeach
                </div>
            @endif

            @if ($project->project_url || $project->repository_url)
                <div class="mt-8 flex flex-wrap gap-3">
                    @if ($project->project_url)
                        <a href="{{ $project->project_url }}" target="_blank" rel="noopener"
                           class="rounded-xl bg-slate-900 px-6 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">
                            Buka project
                        </a>
                    @endif
                    @if ($project->repository_url)
                        <a href="{{ $project->repository_url }}" target="_blank" rel="noopener"
                           class="rounded-xl bg-white px-6 py-3 text-sm font-semibold text-slate-800 ring-1 ring-slate-300 transition hover:bg-slate-100">
                            Lihat repository
                        </a>
                    @endif
                </div>
            @endif
        </div>

        @if ($project->images->count() > 0)
            <section class="mt-14">
                <h2 class="mb-5 text-2xl font-extrabold tracking-tight text-slate-900">Gallery</h2>

                <div class="grid grid-cols-2 gap-4 md:grid-cols-3">
                    @foreach ($project->images as $img)
                        <figure>
                            <img src="{{ asset('storage/' . $img->image) }}"
                                 alt="{{ $img->caption ?: $project->title }}"
                                 loading="lazy"
                                 class="aspect-[4/3] w-full rounded-2xl object-cover ring-1 ring-slate-200">
                            @if ($img->caption)
                                <figcaption class="mt-2 text-sm text-slate-500">{{ $img->caption }}</figcaption>
                            @endif
                        </figure>
                    @endforeach
                </div>
            </section>
        @endif
    </article>
@endsection
