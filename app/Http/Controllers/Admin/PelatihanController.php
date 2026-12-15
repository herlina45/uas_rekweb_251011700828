<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelatihan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PelatihanController extends Controller
{
    public const KATEGORIS = [
        'Graphic Design',
        'Digital Illustration',
        'Typography',
        'Branding & Visual Identity',
        'Motion Graphics',
        'Editorial Design',
        'Creative Portfolio',
        'Digital Art',
        '3D Design',
        'Interface & Experience Design',
    ];

    public function index(): View
    {
        $pelatihans = Pelatihan::orderByDesc('id_pelatihan')->get();

        return view('admin.pelatihans.index', compact('pelatihans'));
    }

    public function create(): View
    {
        $kategoris = self::KATEGORIS;

        return view('admin.pelatihans.create', compact('kategoris'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePelatihan($request);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $this->storeUploadedImage(
                $request->file('gambar'),
                $validated['tema']
            );
        }

        Pelatihan::create($validated);

        return redirect()
            ->route('admin.pelatihans.index')
            ->with('success', 'Data pelatihan berhasil ditambahkan.');
    }

    public function show(Pelatihan $pelatihan): View
    {
        return view('admin.pelatihans.show', compact('pelatihan'));
    }

    public function edit(Pelatihan $pelatihan): View
    {
        $kategoris = self::KATEGORIS;

        return view('admin.pelatihans.edit', compact('pelatihan', 'kategoris'));
    }

    public function update(Request $request, Pelatihan $pelatihan): RedirectResponse
    {
        $validated = $this->validatePelatihan($request);

        if ($request->hasFile('gambar')) {
            $newImage = $this->storeUploadedImage(
                $request->file('gambar'),
                $validated['tema']
            );

            $this->deleteUploadedImageIfExists($pelatihan->gambar);
            $validated['gambar'] = $newImage;
        } else {
            unset($validated['gambar']);
        }

        $pelatihan->update($validated);

        return redirect()
            ->route('admin.pelatihans.index')
            ->with('success', 'Data pelatihan berhasil diperbarui.');
    }

    public function destroy(Pelatihan $pelatihan): RedirectResponse
    {
        $this->deleteUploadedImageIfExists($pelatihan->gambar);
        $pelatihan->delete();

        return redirect()
            ->route('admin.pelatihans.index')
            ->with('success', 'Data pelatihan berhasil dihapus.');
    }

    public function exportPdf(): Response
    {
        $pelatihans = Pelatihan::orderBy('id_pelatihan')->get();

        $pdf = Pdf::loadView('admin.pdf.pelatihans', [
            'pelatihans' => $pelatihans,
            'nim' => '251011700828',
            'generatedAt' => now()->format('d M Y H:i'),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-pelatihan-pixelab-251011700828.pdf');
    }

    private function validatePelatihan(Request $request): array
    {
        return $request->validate([
            'tema' => ['required', 'string', 'max:255'],
            'mentor' => ['required', 'string', 'max:255'],
            'platform' => ['required', 'string', 'max:255'],
            'waktu' => ['required', 'date'],
            'kategori' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'durasi' => ['nullable', 'string', 'max:100'],
            'biaya' => ['required', 'integer', 'min:0'],
            'level' => ['nullable', 'string', 'max:100'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'tema.required' => 'Tema pelatihan wajib diisi.',
            'mentor.required' => 'Nama mentor wajib diisi.',
            'platform.required' => 'Platform pelatihan wajib diisi.',
            'waktu.required' => 'Waktu pelaksanaan wajib diisi.',
            'waktu.date' => 'Format waktu pelaksanaan tidak valid.',
            'kategori.required' => 'Kategori pelatihan wajib dipilih.',
            'biaya.required' => 'Biaya pelatihan wajib diisi (masukkan 0 jika gratis).',
            'biaya.integer' => 'Biaya pelatihan harus berupa angka bulat.',
            'biaya.min' => 'Biaya pelatihan tidak boleh kurang dari 0.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }

    private function storeUploadedImage($file, string $tema): string
    {
        $directory = public_path('images/pelatihans');

        if (!File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $extension = strtolower($file->getClientOriginalExtension());
        $slug = Str::slug($tema) ?: 'pelatihan';

        $filename = $slug . '-' . time() . '-' . Str::random(5) . '.' . $extension;

        $file->move($directory, $filename);

        return $filename;
    }

    private function deleteUploadedImageIfExists(?string $gambar): void
    {
        if (empty($gambar)) {
            return;
        }

        $filename = basename($gambar);
        $path = public_path('images/pelatihans/' . $filename);

        if (File::exists($path) && File::isFile($path)) {
            File::delete($path);
        }
    }
}
