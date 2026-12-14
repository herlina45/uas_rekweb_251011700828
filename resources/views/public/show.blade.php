@extends('layouts.public')

@section('title', $pelatihan->tema . ' — PIXELAB')

@section('content')
<section class="py-5">
    <div class="container">
        <a href="{{ route('katalog.index') }}" class="btn btn-sm px-btn-dark mb-4">&larr; Kembali ke Katalog</a>

        <div class="px-card overflow-hidden">
            <div class="row g-0">
                <div class="col-lg-5" style="border-right: 2px solid #17191B;">
                    <img src="{{ $pelatihan->image_url }}" alt="{{ $pelatihan->tema }}" class="w-100 h-100" style="min-height: 300px; max-height: 440px; object-fit: cover;">
                </div>
                <div class="col-lg-7 p-4 p-md-5">
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="px-lime-pill">{{ $pelatihan->kategori }}</span>
                        @if($pelatihan->level)
                        <span class="badge text-bg-dark align-self-center">{{ $pelatihan->level }}</span>
                        @endif
                    </div>

                    <h1 class="h2 fw-bold mb-3">{{ $pelatihan->tema }}</h1>

                    <div class="mb-3">
                        <span class="fw-bold">Mentor:</span> {{ $pelatihan->mentor }}
                        <span class="badge text-bg-warning text-dark ms-1">Fictional Guest Mentor</span>
                    </div>

                    <p class="mb-4">{{ $pelatihan->deskripsi }}</p>

                    <div class="row g-3 small border-top pt-3">
                        <div class="col-sm-6">
                            <div class="px-muted text-uppercase fw-bold">Platform</div>
                            <div class="fw-bold">{{ $pelatihan->platform }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="px-muted text-uppercase fw-bold">Waktu Pelaksanaan</div>
                            <div class="fw-bold">{{ optional($pelatihan->waktu)->format('d M Y, H:i') ?? $pelatihan->waktu }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="px-muted text-uppercase fw-bold">Durasi</div>
                            <div class="fw-bold">{{ $pelatihan->durasi ?: '-' }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="px-muted text-uppercase fw-bold">Biaya</div>
                            <div class="fw-bold">
                                {{ $pelatihan->biaya > 0 ? 'Rp ' . number_format($pelatihan->biaya, 0, ',', '.') : 'Gratis' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection