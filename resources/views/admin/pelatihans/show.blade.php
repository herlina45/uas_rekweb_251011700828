@extends('layouts.admin')

@section('title', 'Detail Pelatihan — Admin PIXELAB')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <span class="px-lime-pill mb-2">DETAIL DATA</span>
        <h1 class="h3 fw-bold mb-0">{{ $pelatihan->tema }}</h1>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.pelatihans.index') }}" class="btn btn-sm btn-outline-dark">&larr; Kembali</a>
        <a href="{{ route('admin.pelatihans.edit', $pelatihan->id_pelatihan) }}" class="btn btn-sm px-btn-lime">Edit</a>
        <form action="{{ route('admin.pelatihans.destroy', $pelatihan->id_pelatihan) }}" method="POST" class="d-inline form-delete-pelatihan" data-tema="{{ $pelatihan->tema }}">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
        </form>
    </div>
</div>

<div class="px-card overflow-hidden">
    <div class="row g-0">
        <div class="col-md-4" style="border-right: 2px solid #17191B;">
            <img src="{{ $pelatihan->image_url }}" alt="{{ $pelatihan->tema }}" class="w-100 h-100" style="min-height: 260px; object-fit: cover;">
        </div>
        <div class="col-md-8 p-4">
            <dl class="row mb-0">
                <dt class="col-sm-4">ID Pelatihan</dt>
                <dd class="col-sm-8">{{ $pelatihan->id_pelatihan }}</dd>

                <dt class="col-sm-4">Kategori</dt>
                <dd class="col-sm-8">{{ $pelatihan->kategori }}</dd>

                <dt class="col-sm-4">Mentor</dt>
                <dd class="col-sm-8">{{ $pelatihan->mentor }} <span class="badge text-bg-warning text-dark">Fictional Guest Mentor</span></dd>

                <dt class="col-sm-4">Platform</dt>
                <dd class="col-sm-8">{{ $pelatihan->platform }}</dd>

                <dt class="col-sm-4">Waktu</dt>
                <dd class="col-sm-8">{{ optional($pelatihan->waktu)->format('d M Y H:i') ?? $pelatihan->waktu }}</dd>

                <dt class="col-sm-4">Durasi</dt>
                <dd class="col-sm-8">{{ $pelatihan->durasi ?: '-' }}</dd>

                <dt class="col-sm-4">Biaya</dt>
                <dd class="col-sm-8">{{ $pelatihan->biaya > 0 ? 'Rp ' . number_format($pelatihan->biaya, 0, ',', '.') : 'Gratis' }}</dd>

                <dt class="col-sm-4">Level</dt>
                <dd class="col-sm-8">{{ $pelatihan->level ?: '-' }}</dd>

                <dt class="col-sm-4">Deskripsi</dt>
                <dd class="col-sm-8">{{ $pelatihan->deskripsi ?: '-' }}</dd>
            </dl>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function() {
        $('.form-delete-pelatihan').on('submit', function(e) {
            const tema = $(this).data('tema') || 'data ini';
            if (!confirm('Yakin ingin menghapus pelatihan "' + tema + '"? Tindakan ini tidak dapat dibatalkan.')) {
                e.preventDefault();
            }
        });
    });
</script>
@endpush