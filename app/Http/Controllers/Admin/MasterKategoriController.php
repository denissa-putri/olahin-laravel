<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MasterKategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MasterKategoriController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $items = MasterKategori::withCount('bahan')
            ->when($q !== '', fn ($query) => $query->where('nama_kategori', 'like', "%{$q}%"))
            ->orderBy('nama_kategori')
            ->paginate(12)
            ->withQueryString();

        return view('admin.master-kategori.index', compact('items', 'q'));
    }

    public function create(): View
    {
        return view('admin.master-kategori.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100', 'unique:master_kategori,nama_kategori'],
        ]);

        MasterKategori::create($validated);

        return redirect()->route('admin.master-kategori.index')->with('ok', 'Kategori berhasil ditambahkan.');
    }

    public function edit(MasterKategori $master_kategori): View
    {
        return view('admin.master-kategori.edit', ['item' => $master_kategori]);
    }

    public function update(Request $request, MasterKategori $master_kategori): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:100',
                Rule::unique('master_kategori', 'nama_kategori')->ignore($master_kategori->id_kategori, 'id_kategori'),
            ],
        ]);

        $master_kategori->update($validated);

        return redirect()->route('admin.master-kategori.index')->with('ok', 'Kategori berhasil diperbarui.');
    }

    public function destroy(MasterKategori $master_kategori): RedirectResponse
    {
        $master_kategori->delete();

        return back()->with('ok', 'Kategori berhasil dihapus.');
    }
}
