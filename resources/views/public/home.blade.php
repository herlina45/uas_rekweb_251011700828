@extends('layouts.public')

@section('title', 'PIXELAB — Make Your Ideas Take Shape.')

@section('content')
<section class="px-hero py-5">
    <div class="container py-3">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="px-lime-pill mb-3">CREATIVE DIGITAL SKILLS ACADEMY</span>
                <h1 class="display-4 fw-black text-uppercase mb-3">Make Your Ideas Take Shape.</h1>
                <p class="lead mb-4" style="color: #F4F2EB;">
                    Platform pelatihan online untuk mengasah keterampilan visual dan industri kreatif digital—dari ilustrasi, tipografi, dan identitas merek hingga motion graphics dan 3D.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('katalog.index') }}" class="btn px-btn-lime px-4 py-2">Jelajahi Katalog Pelatihan</a>
                    <a href="{{ route('about') }}" class="btn btn-outline-light px-4 py-2">Tentang PIXELAB</a>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="p-4 bg-white text-dark" style="border: 2px solid #D5FF45; box-shadow: 6px 6px 0px #D5FF45;">
                    <div class="small fw-bold text-uppercase px-muted mb-1">Fokus Utama</div>
                    <h2 class="h5 fw-bold mb-2">Visual & Kreatif Digital</h2>
                    <p class="small mb-0">
                        Dirancang untuk eksplorasi desain visual, komposisi, dan produksi kreatif bersama jajaran <strong>Fictional Guest Mentor</strong>.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="px-lime-pill mb-2">KATEGORI PELATIHAN</span>
                <h2 class="h3 fw-bold mb-0">Bidang Kreatif Tersedia</h2>
            </div>
            <a href="{{ route('katalog.index') }}" class="btn btn-sm px-btn-dark">Lihat Semua</a>
        </div>

        <div class="row g-3">
            @forelse($categories as $kategori)
            <div class="col-6 col-md-4 col-lg-3">
                <a href="{{ route('katalog.index', ['kategori' => $kategori]) }}" class="text-decoration-none text-dark d-block h-100">
                    <div class="px-card p-3 h-100">
                        <div class="fw-bold">{{ $kategori }}</div>
                    </div>
                </a>
            </div>
            @empty
            <div class="col-12">
                <div class="px-card p-4">Belum ada kategori pelatihan di database.</div>
            </div>
            @endforelse
        </div>
    </div>
</section>

<section class="py-4 pb-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="px-lime-pill mb-2">FEATURED TRAINING</span>
                <h2 class="h3 fw-bold mb-0">Pelatihan Pilihan</h2>
            </div>
            <a href="{{ route('katalog.index') }}" class="btn btn-sm px-btn-lime">Buka Katalog</a>
        </div>

        <div class="row g-4">
            @forelse($featuredPelatihans as $item)
            <div class="col-md-6 col-lg-4">
                <div class="px-card h-100 d-flex flex-column">
                    <img src="{{ $item->image_url }}" alt="{{ $item->tema }}" class="w-100" style="height: 200px; object-fit: cover; border-bottom: 2px solid #17191B;">
                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                            <span class="badge text-bg-dark">{{ $item->kategori }}</span>
                            <span class="small fw-bold px-muted">{{ $item->platform }}</span>
                        </div>
                        <h3 class="h5 fw-bold">{{ $item->tema }}</h3>
                        <p class="small mb-2">
                            <strong>Mentor:</strong> {{ $item->mentor }} <span class="badge text-bg-warning text-dark">Fictional Guest Mentor</span>
                        </p>
                        <p class="small px-muted mb-3">
                            {{ \Illuminate\Support\Str::limit($item->deskripsi, 100) }}
                        </p>
                        <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
                            <span class="small fw-bold">
                                {{ $item->biaya > 0 ? 'Rp ' . number_format($item->biaya, 0, ',', '.') : 'Gratis' }}
                            </span>
                            <a href="{{ route('pelatihan.show', $item->id_pelatihan) }}" class="btn btn-sm px-btn-dark">Detail</a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="px-card p-4">Belum ada data pelatihan tersedia.</div>
            </div>
            @endforelse
        </div>
    </div>
</section>
@endsection