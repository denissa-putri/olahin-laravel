<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BeritaTrending;
use App\Models\MasterBahan;
use App\Models\MasterKategori;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_users' => User::count(),
            'total_admin' => User::where('role', 'admin')->count(),
            'total_berita' => BeritaTrending::count(),
            'total_views' => (int) BeritaTrending::sum('views'),
            'total_bahan' => MasterBahan::count(),
            'total_kategori' => MasterKategori::count(),
        ];

        $beritaTerbaru = BeritaTrending::orderByDesc('id_berita')->limit(5)->get();
        $userTerbaru = User::orderByDesc('id_user')->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'beritaTerbaru', 'userTerbaru'));
    }
}
