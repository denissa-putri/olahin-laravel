<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BeritaTrending;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BeritaController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $items = BeritaTrending::query()
            ->when($q !== '', fn ($query) => $query->where('judul', 'like', "%{$q}%"))
            ->orderByDesc('id_berita')
            ->paginate(10)
            ->withQueryString();

        return view('admin.berita.index', compact('items', 'q'));
    }

    public function create(): View
    {
        return view('admin.berita.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'gambar_url' => ['nullable', 'string', 'max:255'],
            'link_tujuan' => ['required', 'string', 'max:255'],
            'views' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['views'] = $validated['views'] ?? 0;

        BeritaTrending::create($validated);

        return redirect()->route('admin.berita.index')->with('ok', 'Berita berhasil ditambahkan.');
    }

    public function edit(BeritaTrending $berita): View
    {
        return view('admin.berita.edit', ['item' => $berita]);
    }

    public function update(Request $request, BeritaTrending $berita): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'gambar_url' => ['nullable', 'string', 'max:255'],
            'link_tujuan' => ['required', 'string', 'max:255'],
            'views' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['views'] = $validated['views'] ?? 0;

        $berita->update($validated);

        return redirect()->route('admin.berita.index')->with('ok', 'Berita berhasil diperbarui.');
    }

    public function destroy(BeritaTrending $berita): RedirectResponse
    {
        $berita->delete();

        return back()->with('ok', 'Berita berhasil dihapus.');
    }
}
