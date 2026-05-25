<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use Illuminate\Http\Request;

class ArtikelController extends Controller
{
    public function index()
    {
        $artikels = Artikel::with('author')->latest()->paginate(6);

        return view('artikel.index', compact('artikels'));
    }

    public function create()
    {
        abort_unless(auth()->user()->hasAnyRole(['admin', 'editor']), 403);

        return view('artikel.create');
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->hasAnyRole(['admin', 'editor']), 403);

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        Artikel::create([
            'title' => $request->title,
            'content' => $request->content,
            'author_id' => auth()->id(),
        ]);

        return redirect()->route('home')->with('success', 'Artikel berhasil dibuat.');
    }

    public function show(Artikel $artikel)
    {
        return view('artikel.show', compact('artikel'));
    }

    public function edit(Artikel $artikel)
    {
        abort_unless(auth()->user()->hasAnyRole(['admin', 'editor']), 403);

        return view('artikel.edit', compact('artikel'));
    }

    public function update(Request $request, Artikel $artikel)
    {
        abort_unless(auth()->user()->hasAnyRole(['admin', 'editor']), 403);

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $artikel->update([
            'title' => $request->title,
            'content' => $request->content,
        ]);

        return redirect()->route('artikel.show', $artikel)->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Artikel $artikel)
    {
        abort_unless(auth()->user()->hasAnyRole(['admin', 'editor']), 403);

        $artikel->delete();

        return redirect()->route('home')->with('success', 'Artikel berhasil dihapus.');
    }
}
