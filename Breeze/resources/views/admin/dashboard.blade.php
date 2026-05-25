<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Dashboard Admin
        </h2>
    </x-slot>

    <div class="p-6" style="color: white">
        Selamat datang Andrian.
        @yield('content')
    </div>
</x-app-layout>
