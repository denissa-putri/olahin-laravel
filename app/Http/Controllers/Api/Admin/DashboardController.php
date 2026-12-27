<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\BeritaTrending;
use App\Models\MasterBahan;
use App\Models\MasterKategori;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'stats' => [
                'total_users' => User::count(),
                'total_admin' => User::where('role', 'admin')->count(),
                'total_berita' => BeritaTrending::count(),
                'total_views' => (int) BeritaTrending::sum('views'),
                'total_bahan' => MasterBahan::count(),
                'total_kategori' => MasterKategori::count(),
            ],
            'berita_terbaru' => BeritaTrending::orderByDesc('id_berita')->limit(5)->get(),
            'user_terbaru' => User::orderByDesc('id_user')->limit(5)->get(),
        ]);
    }
}
