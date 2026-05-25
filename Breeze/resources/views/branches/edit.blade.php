<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/form.css') }}">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Branch
        </h2>
    </x-slot>

    <div class="p-6">
        <form action="{{ route('branches.update', $branches->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label>Name</label>
                <input type="text" name="name" value="{{ $branches->name }}" required>
            </div>

            <div class="mb-4">
                <label>Address</label>
                <input type="text" name="address" value="{{ $branches->address }}" required>
            </div>

            <div class="mb-4">
                <label>Phone</label>
                <input type="text" name="phone" value="{{ $branches->phone }}" required>
            </div>

            <button type="submit">Update</button>
        </form>
    </div>
</x-app-layout>
