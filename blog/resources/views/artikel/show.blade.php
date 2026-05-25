<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $artikel->title }} | {{ config('app.name', 'Blog') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-gray-100 text-gray-900">
        <header class="bg-white shadow-sm">
            <div class="max-w-7xl mx-auto px-4 py-5 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <a href="{{ route('home') }}" class="text-xl font-semibold text-gray-900">{{ config('app.name', 'Blog') }}</a>
                    <p class="text-sm text-gray-500">Detail artikel dan informasi penulis.</p>
                </div>

                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-md bg-slate-900 text-white text-sm">Dashboard</a>
                        <a href="{{ route('artikel.create') }}" class="px-4 py-2 rounded-md bg-orange-500 text-white text-sm">Tulis Artikel</a>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 rounded-md border border-slate-300 text-sm">Login</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-4 py-2 rounded-md bg-slate-900 text-white text-sm">Register</a>
                        @endif
                    @endauth
                </div>
            </div>
        </header>

        <main class="max-w-5xl mx-auto px-4 py-10">
            @if (session('success'))
                <div class="mb-6 rounded-lg bg-emerald-100 border border-emerald-200 p-4 text-emerald-900">
                    {{ session('success') }}
                </div>
            @endif

            <article class="rounded-3xl bg-white p-8 shadow-sm border border-slate-200">
                <div class="mb-2 text-sm uppercase tracking-[0.18em] text-slate-500">{{ $artikel->created_at->translatedFormat('d F Y') }}</div>
                <h1 class="text-4xl font-bold text-slate-900">{{ $artikel->title }}</h1>
                <div class="mt-4 text-sm text-slate-600">Penulis: {{ $artikel->author?->name ?? 'Guest' }}</div>
                <div class="mt-10 space-y-6 text-base leading-8 text-slate-700 whitespace-pre-line">{{ $artikel->content }}</div>

                @auth
                    @if (auth()->user()->hasAnyRole(['admin', 'editor']))
                        <div class="mt-10 flex flex-wrap gap-3">
                            <a href="{{ route('artikel.edit', $artikel) }}" class="px-4 py-2 rounded-md bg-slate-900 text-white text-sm">Edit</a>
                            <form action="{{ route('artikel.destroy', $artikel) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-4 py-2 rounded-md bg-red-600 text-white text-sm" onclick="return confirm('Hapus artikel ini?')">Hapus</button>
                            </form>
                        </div>
                    @endif
                @endauth
            </article>
        </main>
    </body>
</html>
