@extends('portfolio.layout')

@section('title', 'Kontak')

@section('content')
    <div class="grid gap-10 lg:grid-cols-12">
        <div class="lg:col-span-5">
            <h1 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Hubungi saya</h1>
            <p class="mt-3 max-w-md leading-relaxed text-slate-600">
                Ada pertanyaan, ide, atau tawaran kerja sama? Isi form di samping dan saya akan membalas lewat email.
            </p>
        </div>

        <div class="lg:col-span-7">
            <div class="rounded-3xl bg-white p-6 ring-1 ring-slate-200 sm:p-8">
                @if (session('success'))
                    <div class="mb-6 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 ring-1 ring-emerald-200">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="name" class="block text-sm font-semibold text-slate-800">Nama</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}"
                                   class="mt-1.5 w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('name')
                                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-semibold text-slate-800">Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}"
                                   class="mt-1.5 w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('email')
                                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="subject" class="block text-sm font-semibold text-slate-800">Subjek <span class="font-normal text-slate-400">(opsional)</span></label>
                        <input type="text" name="subject" id="subject" value="{{ old('subject') }}"
                               class="mt-1.5 w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('subject')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="message" class="block text-sm font-semibold text-slate-800">Pesan</label>
                        <textarea name="message" id="message" rows="5"
                                  class="mt-1.5 w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('message') }}</textarea>
                        @error('message')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="rounded-xl bg-slate-900 px-6 py-3 text-sm font-semibold text-white transition hover:bg-slate-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-900">
                        Kirim pesan
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
