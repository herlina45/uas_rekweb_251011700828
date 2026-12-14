<?php

namespace App\Http\Controllers;

use App\Models\Pelatihan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PelatihanController extends Controller
{
    public function index(): View
    {
        $featuredPelatihans = Pelatihan::orderBy('waktu')->take(6)->get();
        $categories = Pelatihan::select('kategori')->distinct()->orderBy('kategori')->pluck('kategori');

        return view('public.home', compact('featuredPelatihans', 'categories'));
    }

    public function katalog(Request $request): View
    {
        $query = Pelatihan::query();

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('tema', 'like', "%{$search}%")
                    ->orWhere('mentor', 'like', "%{$search}%")
                    ->orWhere('platform', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori') && $request->input('kategori') !== 'all') {
            $query->where('kategori', $request->input('kategori'));
        }

        $pelatihans = $query->orderBy('waktu')->get();
        $categories = Pelatihan::select('kategori')->distinct()->orderBy('kategori')->pluck('kategori');

        return view('public.katalog', compact('pelatihans', 'categories'));
    }

    public function show(Pelatihan $pelatihan): View
    {
        return view('public.show', compact('pelatihan'));
    }

    public function about(): View
    {
        return view('public.about');
    }
}