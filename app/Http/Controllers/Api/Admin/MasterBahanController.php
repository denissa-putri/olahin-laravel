<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MasterBahanRequest;
use App\Models\MasterBahan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MasterBahanController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        $kategoriId = $request->query('kategori', '');

        $items = MasterBahan::with('kategori')
            ->when($q !== '', fn ($query) => $query->where('nama_bahan', 'like', "%{$q}%"))
            ->when($kategoriId !== '', fn ($query) => $query->where('id_kategori', $kategoriId))
            ->orderBy('nama_bahan')
            ->paginate(15);

        return response()->json($items);
    }

    public function store(MasterBahanRequest $request): JsonResponse
    {
        $item = MasterBahan::create($request->validated());

        return response()->json(['data' => $item->load('kategori')], 201);
    }

    public function show(MasterBahan $master_bahan): JsonResponse
    {
        return response()->json(['data' => $master_bahan->load('kategori')]);
    }

    public function update(MasterBahanRequest $request, MasterBahan $master_bahan): JsonResponse
    {
        $master_bahan->update($request->validated());

        return response()->json(['data' => $master_bahan->fresh('kategori')]);
    }

    public function destroy(MasterBahan $master_bahan): JsonResponse
    {
        $master_bahan->delete();

        return response()->json(['message' => 'Master bahan berhasil dihapus.']);
    }
}
