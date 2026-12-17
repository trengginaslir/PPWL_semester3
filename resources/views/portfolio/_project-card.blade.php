{{-- Kartu project, dipakai di home dan halaman daftar project. Butuh variabel $project. --}}
<a href="{{ route('projects.show', $project) }}"
   class="group flex flex-col overflow-hidden rounded-2xl bg-white ring-1 ring-slate-200 transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-slate-200/70 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 motion-reduce:transition-none motion-reduce:hover:translate-y-0">

    <div class="relative aspect-[16/10] overflow-hidden bg-slate-100">
        @if ($project->thumbnail)
            <img src="{{ asset('storage/' . $project->thumbnail) }}"
                 alt="{{ $project->title }}"
                 loading="lazy"
                 class="h-full w-full object-cover transition duration-500 group-hover:scale-105 motion-reduce:transition-none motion-reduce:group-hover:scale-100">
        @else
            <div class="grid h-full w-full place-items-center bg-gradient-to-br from-indigo-100 to-violet-100 text-5xl font-extrabold text-indigo-300">
                {{ Str::upper(Str::substr($project->title, 0, 1)) }}
            </div>
        @endif

        @if ($project->category)
            <span class="absolute left-3 top-3 rounded-full bg-white/90 px-3 py-1 text-xs font-semibold text-slate-700 backdrop-blur">
                {{ $project->category->name }}
            </span>
        @endif
    </div>

    <div class="flex flex-1 flex-col p-5">
        <h3 class="text-lg font-bold leading-snug text-slate-900 transition group-hover:text-indigo-700">
            {{ $project->title }}
        </h3>

        <p class="mt-2 text-sm leading-relaxed text-slate-600">
            {{ $project->short_description ?: Str::limit($project->description, 90) }}
        </p>

        @if ($project->relationLoaded('technologies') && $project->technologies->isNotEmpty())
            <div class="mt-4 flex flex-wrap gap-1.5">
                @foreach ($project->technologies->take(3) as $tech)
                    <span class="rounded-md bg-slate-100 px-2 py-1 text-xs font-medium text-slate-600">{{ $tech->name }}</span>
                @endforeach
            </div>
        @endif

        <p class="mt-auto pt-4 text-xs text-slate-400">
            {{ ($project->project_date ?? $project->created_at)->format('d M Y') }}
        </p>
    </div>
</a>
