@extends('layouts.admin')

@section('title', 'Dashboard Admin — PIXELAB')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <span class="px-lime-pill mb-2">RINGKASAN SISTEM</span>
        <h1 class="h3 fw-bold mb-0">Dashboard Admin PIXELAB</h1>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.pelatihans.create') }}" class="btn px-btn-lime">+ Tambah Pelatihan</a>
        <a href="{{ route('admin.pelatihans.export.pdf') }}" class="btn px-btn-dark">Export PDF</a>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="px-card p-4">
            <div class="small fw-bold text-uppercase px-muted">Total Pelatihan</div>
            <div class="display-6 fw-bold mt-1">{{ $totalPelatihan }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="px-card p-4">
            <div class="small fw-bold text-uppercase px-muted">Kategori Aktif</div>
            <div class="display-6 fw-bold mt-1">{{ $totalKategori }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="px-card p-4">
            <div class="small fw-bold text-uppercase px-muted">Mentor Terdaftar</div>
            <div class="display-6 fw-bold mt-1">{{ $totalMentor }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="px-card p-4">
            <div class="small fw-bold text-uppercase px-muted">Sesi Gratis</div>
            <div class="display-6 fw-bold mt-1">{{ $pelatihanGratis }}</div>
        </div>
    </div>
</div>

<div class="px-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 fw-bold mb-0">Pelatihan Terbaru</h2>
        <a href="{{ route('admin.pelatihans.index') }}" class="btn btn-sm px-btn-dark">Kelola Semua</a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Tema</th>
                    <th>Kategori</th>
                    <th>Mentor</th>
                    <th>Platform</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
                @forelse($terbaru as $item)
                    <tr>
                        <td>{{ $item->id_pelatihan }}</td>
                        <td class="fw-bold">{{ $item->tema }}</td>
                        <td>{{ $item->kategori }}</td>
                        <td>{{ $item->mentor }}</td>
                        <td>{{ $item->platform }}</td>
                        <td>{{ optional($item->waktu)->format('d M Y H:i') ?? $item->waktu }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Belum ada data pelatihan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection