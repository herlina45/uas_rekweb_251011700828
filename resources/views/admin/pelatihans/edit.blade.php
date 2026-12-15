@extends('layouts.admin')

@section('title', 'Edit Pelatihan — Admin PIXELAB')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <span class="px-lime-pill mb-2">PERBARUI DATA</span>
        <h1 class="h3 fw-bold mb-0">Edit Pelatihan #{{ $pelatihan->id_pelatihan }}</h1>
    </div>
    <a href="{{ route('admin.pelatihans.index') }}" class="btn btn-sm px-btn-dark">&larr; Kembali</a>
</div>

<div class="px-card p-4 p-md-5">
    <form action="{{ route('admin.pelatihans.update', $pelatihan->id_pelatihan) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-md-8">
                <label for="tema" class="form-label fw-bold small text-uppercase">Tema Pelatihan *</label>
                <input type="text" id="tema" name="tema" value="{{ old('tema', $pelatihan->tema) }}" class="form-control border-2 border-dark @error('tema') is-invalid @enderror" required>
                @error('tema')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="kategori" class="form-label fw-bold small text-uppercase">Kategori *</label>
                <select id="kategori" name="kategori" class="form-select border-2 border-dark @error('kategori') is-invalid @enderror" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategoris as $kategori)
                    <option value="{{ $kategori }}" {{ old('kategori', $pelatihan->kategori) === $kategori ? 'selected' : '' }}>{{ $kategori }}</option>
                    @endforeach
                </select>
                @error('kategori')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="mentor" class="form-label fw-bold small text-uppercase">Mentor (Fictional Guest Mentor) *</label>
                <input type="text" id="mentor" name="mentor" value="{{ old('mentor', $pelatihan->mentor) }}" class="form-control border-2 border-dark @error('mentor') is-invalid @enderror" required>
                @error('mentor')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="platform" class="form-label fw-bold small text-uppercase">Platform *</label>
                <input type="text" id="platform" name="platform" value="{{ old('platform', $pelatihan->platform) }}" class="form-control border-2 border-dark @error('platform') is-invalid @enderror" required>
                @error('platform')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="waktu" class="form-label fw-bold small text-uppercase">Waktu Pelaksanaan *</label>
                <input type="datetime-local" id="waktu" name="waktu" value="{{ old('waktu', optional($pelatihan->waktu)->format('Y-m-d\TH:i')) }}" class="form-control border-2 border-dark @error('waktu') is-invalid @enderror" required>
                @error('waktu')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="durasi" class="form-label fw-bold small text-uppercase">Durasi</label>
                <input type="text" id="durasi" name="durasi" value="{{ old('durasi', $pelatihan->durasi) }}" class="form-control border-2 border-dark @error('durasi') is-invalid @enderror">
                @error('durasi')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="biaya" class="form-label fw-bold small text-uppercase">Biaya (Rp) *</label>
                <input type="number" id="biaya" name="biaya" min="0" step="1" value="{{ old('biaya', $pelatihan->biaya) }}" class="form-control border-2 border-dark @error('biaya') is-invalid @enderror" required>
                @error('biaya')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="level" class="form-label fw-bold small text-uppercase">Level</label>
                <input type="text" id="level" name="level" value="{{ old('level', $pelatihan->level) }}" class="form-control border-2 border-dark @error('level') is-invalid @enderror">
                @error('level')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="gambar" class="form-label fw-bold small text-uppercase">Ganti Gambar (Opsional, Maks 2 MB)</label>
                <input type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp,image/*" class="form-control border-2 border-dark @error('gambar') is-invalid @enderror">
                @error('gambar')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="mt-2 d-flex align-items-center gap-3">
                    <img src="{{ $pelatihan->image_url }}" alt="{{ $pelatihan->tema }}" class="img-thumbnail" style="width: 72px; height: 72px; object-fit: cover;">
                    <div class="small px-muted">
                        Gambar saat ini: <code>{{ $pelatihan->gambar ?: 'default' }}</code>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <label for="deskripsi" class="form-label fw-bold small text-uppercase">Deskripsi & Materi</label>
                <textarea id="deskripsi" name="deskripsi" rows="4" class="form-control border-2 border-dark @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $pelatihan->deskripsi) }}</textarea>
                @error('deskripsi')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn px-btn-lime px-4">Simpan Perubahan</button>
            <a href="{{ route('admin.pelatihans.index') }}" class="btn btn-outline-dark">Batal</a>
        </div>
    </form>
</div>
@endsection