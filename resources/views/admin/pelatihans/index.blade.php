@extends('layouts.admin')

@section('title', 'Data Pelatihan — Admin PIXELAB')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <span class="px-lime-pill mb-2">MANAJEMEN DATA</span>
        <h1 class="h3 fw-bold mb-0">Daftar Pelatihan Online</h1>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.pelatihans.export.pdf') }}" class="btn px-btn-dark">Export PDF</a>
        <a href="{{ route('admin.pelatihans.create') }}" class="btn px-btn-lime">+ Tambah Pelatihan</a>
    </div>
</div>

<div class="px-card p-3 p-md-4">
    <div class="table-responsive">
        <table id="pelatihansTable" class="table table-striped table-bordered align-middle w-100">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Gambar</th>
                    <th>Tema</th>
                    <th>Kategori</th>
                    <th>Mentor</th>
                    <th>Platform</th>
                    <th>Waktu</th>
                    <th>Biaya</th>
                    <th style="width: 170px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pelatihans as $item)
                    <tr>
                        <td>{{ $item->id_pelatihan }}</td>
                        <td>
                            <img src="{{ $item->image_url }}" alt="{{ $item->tema }}" class="img-thumbnail" style="width: 64px; height: 64px; object-fit: cover;">
                        </td>
                        <td class="fw-bold">{{ $item->tema }}</td>
                        <td>{{ $item->kategori }}</td>
                        <td>
                            {{ $item->mentor }}
                            <div class="small px-muted">Fictional Guest Mentor</div>
                        </td>
                        <td>{{ $item->platform }}</td>
                        <td>{{ optional($item->waktu)->format('d M Y H:i') ?? $item->waktu }}</td>
                        <td>{{ $item->biaya > 0 ? 'Rp ' . number_format($item->biaya, 0, ',', '.') : 'Gratis' }}</td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                <a href="{{ route('admin.pelatihans.show', $item->id_pelatihan) }}" class="btn btn-sm btn-outline-dark">Detail</a>
                                <a href="{{ route('admin.pelatihans.edit', $item->id_pelatihan) }}" class="btn btn-sm px-btn-lime">Edit</a>
                                <form action="{{ route('admin.pelatihans.destroy', $item->id_pelatihan) }}" method="POST" class="d-inline form-delete-pelatihan" data-tema="{{ $item->tema }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        $('#pelatihansTable').DataTable({
            pageLength: 10,
            order: [[0, 'desc']]
        });

        $('.form-delete-pelatihan').on('submit', function (e) {
            const tema = $(this).data('tema') || 'data ini';
            if (!confirm('Yakin ingin menghapus pelatihan "' + tema + '"? Tindakan ini tidak dapat dibatalkan.')) {
                e.preventDefault();
            }
        });
    });
</script>
@endpush