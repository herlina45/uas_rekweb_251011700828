<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Data Pelatihan PIXELAB</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #17191B;
            margin: 18px;
        }

        .header {
            border-bottom: 2px solid #17191B;
            padding-bottom: 8px;
            margin-bottom: 14px;
        }

        .title {
            font-size: 16px;
            font-weight: bold;
            margin: 0 0 4px 0;
        }

        .meta {
            font-size: 9px;
            color: #555555;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #17191B;
            padding: 6px 7px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background-color: #17191B;
            color: #F4F2EB;
            font-weight: bold;
        }

        tr:nth-child(even) td {
            background-color: #F4F2EB;
        }

        .footer-note {
            margin-top: 12px;
            padding-top: 6px;
            border-top: 1px solid #858585;
            font-size: 8.5px;
            color: #555555;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="title">PIXELAB — Laporan Data Pelatihan Online</div>
        <div class="meta">
            Penyusun: Herlina Triansah | NIM: {{ $nim }} | Tagline: "Make Your Ideas Take Shape." | Dicetak: {{ $generatedAt }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">ID</th>
                <th style="width: 24%;">Tema Pelatihan</th>
                <th style="width: 16%;">Kategori</th>
                <th style="width: 17%;">Mentor (Fictional Guest)</th>
                <th style="width: 14%;">Platform</th>
                <th style="width: 13%;">Waktu</th>
                <th style="width: 11%;">Biaya</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pelatihans as $item)
            <tr>
                <td>{{ $item->id_pelatihan }}</td>
                <td>{{ $item->tema }}</td>
                <td>{{ $item->kategori }}</td>
                <td>{{ $item->mentor }}</td>
                <td>{{ $item->platform }}</td>
                <td>{{ optional($item->waktu)->format('d M Y H:i') ?? $item->waktu }}</td>
                <td>{{ $item->biaya > 0 ? 'Rp ' . number_format($item->biaya, 0, ',', '.') : 'Gratis' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center;">Tidak ada data pelatihan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer-note">
        Dokumen akademik PIXELAB — Herlina Triansah (NIM: {{ $nim }}). Karakter mentor berlabel Fictional Guest Mentor bersifat fiktif untuk keperluan demonstrasi akademik.
    </div>
</body>

</html>