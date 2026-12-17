@extends('portfolio.layout')

@section('title', config('portfolio.name') . ' - Portfolio')
@section('meta_description', config('portfolio.headline'))

@section('content')
    {{-- Hero --}}
    <section class="grid items-center gap-10 py-4 md:py-12 lg:grid-cols-12">
        <div class="lg:col-span-7">
            <h1 class="text-4xl font-extrabold leading-[1.08] tracking-tight text-slate-900 sm:text-6xl">
                Halo, saya {{ config('portfolio.name') }}.
            </h1>

            <p class="mt-5 max-w-xl text-lg leading-relaxed text-slate-600">
                {{ config('portfolio.bio') }}
            </p>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('projects') }}"
                   class="rounded-xl bg-slate-900 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-slate-300/60 transition hover:bg-slate-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-900">
                    Lihat project
                </a>
                <a href="{{ route('contact') }}"
                   class="rounded-xl bg-white px-6 py-3 text-sm font-semibold text-slate-800 ring-1 ring-slate-300 transition hover:bg-slate-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-900">
                    Hubungi saya
                </a>
            </div>
        </div>

        <div class="lg:col-span-5">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-indigo-600 to-violet-600 p-8 text-white shadow-xl shadow-indigo-200">
                <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full bg-white/10"></div>
                <div class="pointer-events-none absolute -bottom-20 -left-10 h-48 w-48 rounded-full bg-violet-300/30 blur-2xl"></div>

                <div class="relative">
                    <h2 class="text-lg font-bold">Skills</h2>

                    @if ($skills->isNotEmpty())
                        <div class="mt-4 flex flex-wrap gap-2">
                            @foreach ($skills as $skill)
                                <span class="rounded-full bg-white/15 px-3 py-1.5 text-sm font-medium ring-1 ring-white/25">
                                    {{ $skill->name }}
                                </span>
                            @endforeach
                        </div>
                    @else
                        <p class="mt-4 text-sm text-indigo-100">Belum ada skill yang ditambahkan.</p>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Project unggulan --}}
    <section class="mt-16">
        <div class="mb-6 flex items-end justify-between gap-4">
            <h2 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Project unggulan</h2>
            <a href="{{ route('projects') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">Lihat semua project</a>
        </div>

        @if ($featured->isNotEmpty())
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($featured as $project)
                    @include('portfolio._project-card', ['project' => $project])
                @endforeach
            </div>
        @else
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500">
                Belum ada project unggulan. Tandai project sebagai unggulan lewat halaman Kelola.
            </div>
        @endif
    </section>

    {{-- Ajakan menghubungi --}}
    <section class="relative mt-20 overflow-hidden rounded-3xl bg-slate-900 px-8 py-12 sm:px-14">
        <div class="pointer-events-none absolute -right-20 -top-24 h-72 w-72 rounded-full bg-indigo-500/30 blur-3xl"></div>

        <div class="relative flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-white sm:text-3xl">Punya ide atau project?</h2>
                <p class="mt-2 max-w-md text-slate-300">Ceritakan lewat form kontak. Saya akan membalas secepatnya.</p>
            </div>
            <a href="{{ route('contact') }}"
               class="shrink-0 rounded-xl bg-white px-6 py-3 text-center text-sm font-semibold text-slate-900 transition hover:bg-indigo-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                Kirim pesan
            </a>
        </div>
    </section>
@endsection
