@extends('layouts.public')

@section('title', 'Katalog Pelatihan — PIXELAB')

@section('content')
<section class="py-5">
    <div class="container">
        <span class="px-lime-pill mb-2">KATALOG PELATIHAN ONLINE</span>
        <h1 class="display-6 fw-bold mb-4">Eksplorasi Kelas Kreatif Digital</h1>

        <form action="{{ route('katalog.index') }}" method="GET" class="px-card p-3 p-md-4 mb-4">
            <div class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label for="search" class="form-label fw-bold small text-uppercase">Cari Tema / Mentor / Platform</label>
                    <input type="text" id="search" name="search" value="{{ request('search') }}" class="form-control border-2 border-dark" placeholder="Contoh: Illustration, Alucard, Zoom...">
                </div>
                <div class="col-md-4">
                    <label for="kategori" class="form-label fw-bold small text-uppercase">Filter Kategori</label>
                    <select id="kategori" name="kategori" class="form-select border-2 border-dark">
                        <option value="all">Semua Kategori</option>
                        @foreach($categories as $kategori)
                        <option value="{{ $kategori }}" {{ request('kategori') === $kategori ? 'selected' : '' }}>
                            {{ $kategori }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn px-btn-lime">Terapkan</button>
                </div>
            </div>
        </form>

        <div class="row g-4">
            @forelse($pelatihans as $item)
            <div class="col-md-6 col-lg-4">
                <div class="px-card h-100 d-flex flex-column">
                    <img src="{{ $item->image_url }}" alt="{{ $item->tema }}" class="w-100" style="height: 200px; object-fit: cover; border-bottom: 2px solid #17191B;">
                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                            <span class="badge text-bg-dark">{{ $item->kategori }}</span>
                            <span class="small px-muted">{{ optional($item->waktu)->format('d M Y H:i') ?? $item->waktu }}</span>
                        </div>
                        <h2 class="h5 fw-bold">{{ $item->tema }}</h2>
                        <p class="small mb-1">
                            <strong>Mentor:</strong> {{ $item->mentor }} <span class="badge text-bg-warning text-dark">Fictional Guest Mentor</span>
                        </p>
                        <p class="small mb-2"><strong>Platform:</strong> {{ $item->platform }}</p>
                        <p class="small px-muted mb-3">{{ \Illuminate\Support\Str::limit($item->deskripsi, 110) }}</p>
                        <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
                            <span class="fw-bold small">
                                {{ $item->biaya > 0 ? 'Rp ' . number_format($item->biaya, 0, ',', '.') : 'Gratis' }}
                            </span>
                            <a href="{{ route('pelatihan.show', $item->id_pelatihan) }}" class="btn btn-sm px-btn-lime">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="px-card p-4 text-center">
                    <p class="mb-2 fw-bold">Tidak ada pelatihan yang cocok dengan pencarian atau filter.</p>
                    <a href="{{ route('katalog.index') }}" class="btn btn-sm px-btn-dark">Reset Filter</a>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</section>
@endsection