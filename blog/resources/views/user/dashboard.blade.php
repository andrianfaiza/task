<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard User</h2>
            <p class="text-sm text-gray-600">Selamat datang! Temukan artikel terbaru dan kelola profil Anda.</p>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid gap-6 md:grid-cols-3">
                <div class="rounded-3xl bg-white p-6 shadow-sm border border-slate-200">
                    <div class="text-sm font-semibold uppercase tracking-[0.24em] text-slate-600">Artikel Tersedia</div>
                    <div class="mt-4 text-4xl font-bold text-slate-900">{{ \App\Models\Artikel::count() }}</div>
                    <div class="mt-2 text-sm text-slate-500">Total artikel untuk dibaca</div>
                </div>

                <div class="rounded-3xl bg-white p-6 shadow-sm border border-slate-200">
                    <div class="text-sm font-semibold uppercase tracking-[0.24em] text-slate-600">Profil Anda</div>
                    <div class="mt-4 text-lg font-semibold text-slate-900">{{ auth()->user()->name }}</div>
                    <div class="mt-2 text-sm text-slate-500">{{ auth()->user()->email }}</div>
                </div>

                <div class="rounded-3xl bg-white p-6 shadow-sm border border-slate-200">
                    <div class="text-sm font-semibold uppercase tracking-[0.24em] text-slate-600">Peran Anda</div>
                    <div class="mt-4 text-lg font-semibold text-slate-900">{{ ucfirst(auth()->user()->roles->pluck('name')->first() ?? 'User') }}</div>
                    <div class="mt-2 text-sm text-slate-500">Akses melihat artikel dan profil.</div>
                </div>
            </div>

            <div class="mt-8 grid gap-6 lg:grid-cols-2">
                <div class="rounded-3xl bg-white p-6 shadow-sm border border-slate-200">
                    <h3 class="text-lg font-semibold text-slate-900">Telusuri Artikel</h3>
                    <p class="mt-3 text-sm text-slate-600">Baca artikel terbaru atau cari konten yang menarik.</p>
                    <a href="{{ route('home') }}" class="mt-5 inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">Buka Blog</a>
                </div>

                <div class="rounded-3xl bg-white p-6 shadow-sm border border-slate-200">
                    <h3 class="text-lg font-semibold text-slate-900">Ubah Profil</h3>
                    <p class="mt-3 text-sm text-slate-600">Perbarui nama pengguna, email, dan informasi dasar Anda.</p>
                    <a href="{{ route('profile.edit') }}" class="mt-5 inline-flex items-center rounded-md bg-orange-600 px-4 py-2 text-sm font-semibold text-white hover:bg-orange-700">Edit Profil</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
