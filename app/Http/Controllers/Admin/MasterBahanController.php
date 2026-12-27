<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MasterBahanRequest;
use App\Models\MasterBahan;
use App\Models\MasterKategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MasterBahanController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $kategoriId = $request->query('kategori', '');

        $items = MasterBahan::with('kategori')
            ->when($q !== '', fn ($query) => $query->where('nama_bahan', 'like', "%{$q}%"))
            ->when($kategoriId !== '', fn ($query) => $query->where('id_kategori', $kategoriId))
            ->orderBy('nama_bahan')
            ->paginate(12)
            ->withQueryString();

        $kategoriList = MasterKategori::orderBy('nama_kategori')->get();

        return view('admin.master-bahan.index', compact('items', 'kategoriList', 'q', 'kategoriId'));
    }

    public function create(): View
    {
        $kategori = MasterKategori::orderBy('nama_kategori')->get();

        return view('admin.master-bahan.create', compact('kategori'));
    }

    public function store(MasterBahanRequest $request): RedirectResponse
    {
        MasterBahan::create($request->validated());

        return redirect()->route('admin.master-bahan.index')->with('ok', 'Master bahan berhasil ditambahkan.');
    }

    public function edit(MasterBahan $master_bahan): View
    {
        return view('admin.master-bahan.edit', [
            'item' => $master_bahan,
            'kategori' => MasterKategori::orderBy('nama_kategori')->get(),
        ]);
    }

    public function update(MasterBahanRequest $request, MasterBahan $master_bahan): RedirectResponse
    {
        $master_bahan->update($request->validated());

        return redirect()->route('admin.master-bahan.index')->with('ok', 'Master bahan berhasil diperbarui.');
    }

    public function destroy(MasterBahan $master_bahan): RedirectResponse
    {
        $master_bahan->delete();

        return back()->with('ok', 'Master bahan berhasil dihapus.');
    }
}
