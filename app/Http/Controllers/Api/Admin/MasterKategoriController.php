<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\MasterKategori;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MasterKategoriController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));

        $items = MasterKategori::withCount('bahan')
            ->when($q !== '', fn ($query) => $query->where('nama_kategori', 'like', "%{$q}%"))
            ->orderBy('nama_kategori')
            ->paginate(15);

        return response()->json($items);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100', 'unique:master_kategori,nama_kategori'],
        ]);

        $item = MasterKategori::create($validated);

        return response()->json(['data' => $item], 201);
    }

    public function show(MasterKategori $master_kategori): JsonResponse
    {
        return response()->json(['data' => $master_kategori->loadCount('bahan')]);
    }

    public function update(Request $request, MasterKategori $master_kategori): JsonResponse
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

        return response()->json(['data' => $master_kategori->fresh()]);
    }

    public function destroy(MasterKategori $master_kategori): JsonResponse
    {
        $master_kategori->delete();

        return response()->json(['message' => 'Kategori berhasil dihapus.']);
    }
}
