
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white-800 header">
            Categories
            <a href="{{route('categories.create')}}">+ Create</a>
        </h2>
    </x-slot>

    <div class="p-6">
        <table>
    <thead>
        <tr>
            <td>No</td>
            <td>Name</td>
            <td>Aksi</td>
        </tr>
    </thead>
    <tbody>
        @foreach ($categories as $categories)
        <tr>
            <td>{{$loop->iteration}}</td>
            <td>{{$categories->name}}</td>
            <td class='table-action'>
                <a class='btn-edit' href="{{route('categories.edit', $categories->id)}}">Edit</a>
                <form action="{{route('categories.destroy', $categories->id)}}" method="POST">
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
