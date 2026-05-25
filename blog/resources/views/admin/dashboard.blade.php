<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard Admin</h2>
            <p class="text-sm text-gray-600">Kelola artikel, pengguna, dan pengaturan utama aplikasi blog.</p>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid gap-6 md:grid-cols-2">
                <div class="rounded-3xl bg-white p-6 shadow-sm border border-slate-200">
                    <div class="text-sm font-semibold uppercase tracking-[0.24em] text-orange-600">Statistik</div>
                    <div class="mt-4 text-4xl font-bold text-slate-900">{{ \App\Models\Artikel::count() }}</div>
                    <div class="mt-2 text-sm text-slate-500">Total artikel yang terdaftar</div>
                </div>

                <div class="rounded-3xl bg-white p-6 shadow-sm border border-slate-200">
                    <div class="text-sm font-semibold uppercase tracking-[0.24em] text-slate-600">Pengguna</div>
                    <div class="mt-4 text-4xl font-bold text-slate-900">{{ \App\Models\User::count() }}</div>
                    <div class="mt-2 text-sm text-slate-500">Total user terdaftar</div>
                </div>
            </div>

            <div class="mt-8 grid gap-6 lg:grid-cols-3">
                <div class="rounded-3xl bg-white p-6 shadow-sm border border-slate-200">
                    <h3 class="text-lg font-semibold text-slate-900">Kelola Artikel</h3>
                    <p class="mt-3 text-sm text-slate-600">Lihat daftar semua artikel, edit, dan hapus konten yang tidak lagi diperlukan.</p>
                    <a href="{{ route('home') }}" class="mt-5 inline-flex items-center rounded-md bg-orange-600 px-4 py-2 text-sm font-semibold text-white hover:bg-orange-700">Buka Artikel</a>
                </div>

                <div class="rounded-3xl bg-white p-6 shadow-sm border border-slate-200">
                    <h3 class="text-lg font-semibold text-slate-900">Kelola Pengguna</h3>
                    <p class="mt-3 text-sm text-slate-600">Tambahkan, edit, atau lihat peran pengguna yang terhubung pada aplikasi.</p>
                    <a href="{{ url('/admin/users') }}" class="mt-5 inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white">Halaman User</a>
                </div>

                <div class="rounded-3xl bg-white p-6 shadow-sm border border-slate-200">
                    <h3 class="text-lg font-semibold text-slate-900">Buat Artikel Baru</h3>
                    <p class="mt-3 text-sm text-slate-600">Tambahkan konten baru ke blog Anda langsung dari panel admin.</p>
                    <a href="{{ route('artikel.create') }}" class="mt-5 inline-flex items-center rounded-md bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Tulis Artikel</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
