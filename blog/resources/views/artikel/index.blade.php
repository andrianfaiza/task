<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Blog') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-gray-100 text-gray-900">
        <header class="bg-white shadow-sm">
            <div class="max-w-7xl mx-auto px-4 py-5 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <a href="{{ route('home') }}" class="text-xl font-semibold text-gray-900">{{ config('app.name', 'Blog') }}</a>
                    <p class="text-sm text-gray-500">Aplikasi blog sederhana untuk artikel dan berita.</p>
                </div>

                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-md bg-slate-900 text-white text-sm">Dashboard</a>
                        @if (auth()->user()->hasAnyRole(['admin', 'editor']))
                            <a href="{{ route('artikel.create') }}" class="px-4 py-2 rounded-md bg-orange-500 text-white text-sm">Tulis Artikel</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 rounded-md border border-slate-300 text-sm">Login</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-4 py-2 rounded-md bg-slate-900 text-white text-sm">Register</a>
                        @endif
                    @endauth
                </div>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-4 py-10">
            @if (session('success'))
                <div class="mb-6 rounded-lg bg-emerald-100 border border-emerald-200 p-4 text-emerald-900">
                    {{ session('success') }}
                </div>
            @endif

            <section class="mb-8">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-slate-900">Artikel Terbaru</h1>
                        <p class="text-sm text-slate-600">Baca dan kelola artikel untuk blog Anda.</p>
                    </div>
                </div>
            </section>

            <section class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($artikels as $artikel)
                    <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm hover:shadow-md transition">
                        <div class="mb-3 text-xs uppercase tracking-[0.2em] text-slate-500">{{ $artikel->created_at->translatedFormat('d M Y') }}</div>
                        <h2 class="text-xl font-semibold text-slate-900">
                            <a href="{{ route('artikel.show', $artikel) }}" class="hover:text-orange-600">{{ $artikel->title }}</a>
                        </h2>
                        <p class="mt-3 text-sm leading-6 text-slate-600">{{ \Illuminate\Support\Str::limit($artikel->content, 140) }}</p>
                        <div class="mt-5 flex items-center justify-between text-sm text-slate-500">
                            <span>Penulis: {{ $artikel->author?->name ?? 'Guest' }}</span>
                            <a href="{{ route('artikel.show', $artikel) }}" class="text-orange-600 hover:underline">Baca selengkapnya</a>
                        </div>
                    </article>
                @empty
                    <div class="sm:col-span-2 lg:col-span-3 rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500">
                        Belum ada artikel. Silakan buat artikel baru jika sudah login.
                    </div>
                @endforelse
            </section>

            <div class="mt-10">
                {{ $artikels->links() }}
            </div>
        </main>
    </body>
</html>
