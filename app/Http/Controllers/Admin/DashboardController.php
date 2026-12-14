<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelatihan;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalPelatihan = Pelatihan::count();
        $totalKategori = Pelatihan::distinct('kategori')->count('kategori');
        $totalMentor = Pelatihan::distinct('mentor')->count('mentor');
        $pelatihanGratis = Pelatihan::where('biaya', 0)->count();
        $terbaru = Pelatihan::orderByDesc('id_pelatihan')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalPelatihan',
            'totalKategori',
            'totalMentor',
            'pelatihanGratis',
            'terbaru'
        ));
    }
}