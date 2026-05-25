<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/form.css') }}">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Branch
        </h2>
    </x-slot>

    <div class="p-6">
        <form action="{{ route('categories.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label>Name</label>
                <input type="text" name="name" required>
            </div>

            <button type="submit">Simpan</button>
        </form>
    </div>
</x-app-layout>
