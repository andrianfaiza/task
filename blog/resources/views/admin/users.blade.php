<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola User</h2>
            <p class="text-sm text-gray-600">Lihat daftar semua pengguna dan peran mereka di aplikasi.</p>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if ($users->count() > 0)
                <div class="overflow-x-auto rounded-lg border border-slate-200 bg-white shadow-sm">
                    <table class="w-full text-sm">
                        <thead class="border-b border-slate-200 bg-slate-50">
                            <tr>
                                <th class="px-6 py-3 text-left font-semibold text-slate-900">Nama</th>
                                <th class="px-6 py-3 text-left font-semibold text-slate-900">Email</th>
                                <th class="px-6 py-3 text-left font-semibold text-slate-900">Peran</th>
                                <th class="px-6 py-3 text-left font-semibold text-slate-900">Terdaftar</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @foreach ($users as $user)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-6 py-4 font-medium text-slate-900">{{ $user->name }}</td>
                                    <td class="px-6 py-4 text-slate-600">{{ $user->email }}</td>
                                    <td class="px-6 py-4">
                                        @if ($user->roles->count() > 0)
                                            <div class="flex flex-wrap gap-2">
                                                @foreach ($user->roles as $role)
                                                    <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700">
                                                        {{ ucfirst($role->name) }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="text-sm text-slate-400">Belum ada peran</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">{{ $user->created_at->translatedFormat('d M Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $users->links() }}
                </div>
            @else
                <div class="rounded-lg border border-dashed border-slate-300 bg-white p-10 text-center">
                    <p class="text-slate-500">Belum ada user terdaftar.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
