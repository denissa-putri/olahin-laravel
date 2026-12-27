<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\BeritaTrending;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));

        $items = BeritaTrending::query()
            ->when($q !== '', fn ($query) => $query->where('judul', 'like', "%{$q}%"))
            ->orderByDesc('id_berita')
            ->paginate(15);

        return response()->json($items);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'gambar_url' => ['nullable', 'string', 'max:255'],
            'link_tujuan' => ['required', 'string', 'max:255'],
            'views' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['views'] = $validated['views'] ?? 0;

        $item = BeritaTrending::create($validated);

        return response()->json(['data' => $item], 201);
    }

    public function show(BeritaTrending $berita): JsonResponse
    {
        return response()->json(['data' => $berita]);
    }

    public function update(Request $request, BeritaTrending $berita): JsonResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'gambar_url' => ['nullable', 'string', 'max:255'],
            'link_tujuan' => ['required', 'string', 'max:255'],
            'views' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['views'] = $validated['views'] ?? 0;

        $berita->update($validated);

        return response()->json(['data' => $berita->fresh()]);
    }

    public function destroy(BeritaTrending $berita): JsonResponse
    {
        $berita->delete();

        return response()->json(['message' => 'Berita berhasil dihapus.']);
    }
}
