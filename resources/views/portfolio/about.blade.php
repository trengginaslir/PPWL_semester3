@extends('portfolio.layout')

@section('title', 'About - Portfolio')

@section('content')
    <div class="mb-10">
        <h1 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Tentang saya</h1>
        <p class="mt-2 max-w-xl text-slate-600">{{ config('portfolio.bio') }}</p>
    </div>

    <div class="grid gap-12 md:grid-cols-2">
        {{-- Pengalaman --}}
        <section>
            <h2 class="mb-6 text-xl font-bold text-slate-900">Pengalaman</h2>

            @forelse ($experiences as $item)
                @if ($loop->first)
                    <ol class="space-y-8 border-l-2 border-slate-200 pl-6">
                @endif

                <li class="relative">
                    <span class="absolute -left-[33px] top-1.5 h-4 w-4 rounded-full bg-indigo-600 ring-4 ring-slate-50"></span>
                    <p class="text-sm font-medium text-indigo-600">{{ $item->start_year }} - {{ $item->end_year ?? 'sekarang' }}</p>
                    <p class="mt-1 font-semibold text-slate-900">{{ $item->position }}</p>
                    <p class="text-sm text-slate-600">{{ $item->company }}</p>
                </li>

                @if ($loop->last)
                    </ol>
                @endif
            @empty
                <p class="rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-slate-500">Belum ada pengalaman yang ditambahkan.</p>
            @endforelse
        </section>

        {{-- Pendidikan --}}
        <section>
            <h2 class="mb-6 text-xl font-bold text-slate-900">Pendidikan</h2>

            @forelse ($educations as $item)
                @if ($loop->first)
                    <ol class="space-y-8 border-l-2 border-slate-200 pl-6">
                @endif

                <li class="relative">
                    <span class="absolute -left-[33px] top-1.5 h-4 w-4 rounded-full bg-violet-500 ring-4 ring-slate-50"></span>
                    <p class="text-sm font-medium text-violet-600">{{ $item->start_year }} - {{ $item->end_year ?? 'sekarang' }}</p>
                    <p class="mt-1 font-semibold text-slate-900">{{ $item->school }}</p>
                    <p class="text-sm text-slate-600">{{ $item->major }}</p>
                </li>

                @if ($loop->last)
                    </ol>
                @endif
            @empty
                <p class="rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-slate-500">Belum ada pendidikan yang ditambahkan.</p>
            @endforelse
        </section>
    </div>
@endsection
