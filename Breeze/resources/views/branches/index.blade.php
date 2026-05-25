{{-- @extends('admin.dashboard')
@section('title', 'table')
@section('content') --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white-800 header">
            Branches
            <a class="btn-create" href="{{route('branches.create')}}">+ Create</a>
        </h2>
    </x-slot>

    <div class="p-6">
        <table>
            <thead>
        <tr>
            <td>No</td>
            <td>Name</td>
            <td>Address</td>
            <td>Phone</td>
            <td>Aksi</td>
        </tr>
    </thead>
    <tbody>
        @foreach ($branches as $branches)
        <tr>
            <td>{{$loop->iteration}}</td>
            <td>{{$branches->name}}</td>
            <td>{{$branches->address}}</td>
            <td>{{$branches->phone}}</td>
            <td class='table-action'>
                <a class='btn-edit' href="{{route('branches.edit', $branches->id)}}">Edit</a>
                <form action="{{route('branches.destroy', $branches->id)}}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
    </div>
</x-app-layout>
