<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard Editor</h2>
            <p class="text-sm text-gray-600">Akses cepat untuk membuat dan mengelola artikel blog Anda.</p>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid gap-6 lg:grid-cols-2">
                <div class="rounded-3xl bg-white p-6 shadow-sm border border-slate-200">
                    <div class="text-sm font-semibold uppercase tracking-[0.24em] text-orange-600">Artikel Saya</div>
                    <div class="mt-4 text-4xl font-bold text-slate-900">{{ \App\Models\Artikel::where('author_id', auth()->id())->count() }}</div>
                    <div class="mt-2 text-sm text-slate-500">Artikel yang Anda tulis</div>
                </div>

                <div class="rounded-3xl bg-white p-6 shadow-sm border border-slate-200">
                    <div class="text-sm font-semibold uppercase tracking-[0.24em] text-slate-600">Aksi Cepat</div>
                    <div class="mt-4 text-lg font-semibold text-slate-900">Tambah atau edit konten dengan mudah.</div>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('artikel.create') }}" class="inline-flex items-center rounded-md bg-orange-600 px-4 py-2 text-sm font-semibold text-white hover:bg-orange-700">Tulis Baru</a>
                        <a href="{{ route('home') }}" class="inline-flex items-center rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Lihat Semua</a>
                    </div>
                </div>
            </div>

            <div class="mt-8 rounded-3xl bg-white p-6 shadow-sm border border-slate-200">
                <h3 class="text-lg font-semibold text-slate-900">Tips Editor</h3>
                <ul class="mt-4 list-disc space-y-2 pl-5 text-sm text-slate-600">
                    <li>Gunakan judul yang menarik dan ringkas.</li>
                    <li>Jaga paragraf tetap pendek agar mudah dibaca.</li>
                    <li>Tambahkan nilai lewat informasi atau panduan praktis.</li>
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
