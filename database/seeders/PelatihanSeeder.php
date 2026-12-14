<?php

namespace Database\Seeders;

use App\Models\Pelatihan;
use Illuminate\Database\Seeder;

class PelatihanSeeder extends Seeder
{
    public function run(): void
    {
        $pelatihans = [
            [
                'tema' => 'Digital Illustration',
                'gambar' => 'digital-illustration.jpeg',
                'mentor' => 'Alucard',
                'platform' => 'Zoom Studio',
                'waktu' => '2026-12-20 19:00:00',
                'kategori' => 'Digital Illustration',
                'deskripsi' => 'Fictional Guest Mentor: Alucard (Hellsing / Hellsing Ultimate). Pelatihan ilustrasi karakter digital dengan fokus siluet tegas, pencahayaan dramatis, dan ekspresi visual.',
                'durasi' => '2 Jam 30 Menit',
                'biaya' => 150000,
                'level' => 'Intermediate',
            ],
            [
                'tema' => 'Experimental Typography',
                'gambar' => 'experimental-typography.jpeg',
                'mentor' => 'Sateriasis Venomania',
                'platform' => 'Google Meet',
                'waktu' => '2026-12-22 19:30:00',
                'kategori' => 'Typography',
                'deskripsi' => 'Fictional Guest Mentor: Sateriasis Venomania (Evillious Chronicles). Eksperimen struktur huruf, ritme display, dan komposisi tipografi ekspresif.',
                'durasi' => '2 Jam',
                'biaya' => 125000,
                'level' => 'All Levels',
            ],
            [
                'tema' => 'Branding & Visual Identity System',
                'gambar' => 'branding-identity.jpeg',
                'mentor' => 'Astarion',
                'platform' => 'Zoom Studio',
                'waktu' => '2026-12-24 20:00:00',
                'kategori' => 'Branding & Visual Identity',
                'deskripsi' => 'Fictional Guest Mentor: Astarion (Baldur\'s Gate 3). Perancangan identitas visual merek dan presentasi konsep kreatif yang terstruktur.',
                'durasi' => '2 Jam 30 Menit',
                'biaya' => 160000,
                'level' => 'Intermediate',
            ],
            [
                'tema' => 'Editorial Design & Layout Precision',
                'gambar' => 'editorial-design.jpeg',
                'mentor' => 'Hannibal Lecter',
                'platform' => 'Discord Studio',
                'waktu' => '2026-12-27 16:00:00',
                'kategori' => 'Editorial Design',
                'deskripsi' => 'Fictional Guest Mentor: Hannibal Lecter (NBC Hannibal). Art direction, proporsi ruang, dan ketelitian komposisi halaman editorial.',
                'durasi' => '3 Jam',
                'biaya' => 175000,
                'level' => 'Intermediate',
            ],
            [
                'tema' => 'Motion Graphics & Kinetic Pacing',
                'gambar' => 'motion-graphics.jpeg',
                'mentor' => 'Simon "Ghost" Riley',
                'platform' => 'YouTube Live Unlisted',
                'waktu' => '2026-12-29 19:00:00',
                'kategori' => 'Motion Graphics',
                'deskripsi' => 'Fictional Guest Mentor: Simon "Ghost" Riley (Call of Duty). Teknik transisi gerak, timing visual, dan produksi motion graphics ringkas.',
                'durasi' => '2 Jam 30 Menit',
                'biaya' => 150000,
                'level' => 'Intermediate',
            ],
            [
                'tema' => 'Visual Storytelling & Field Sketches',
                'gambar' => 'visual-storytelling.jpeg',
                'mentor' => 'Arthur Morgan',
                'platform' => 'Google Meet',
                'waktu' => '2027-01-03 19:30:00',
                'kategori' => 'Digital Art',
                'deskripsi' => 'Fictional Guest Mentor: Arthur Morgan (Red Dead Redemption 2). Membangun narasi visual dan dokumentasi proses karya seni digital.',
                'durasi' => '2 Jam',
                'biaya' => 0,
                'level' => 'All Levels',
            ],
            [
                'tema' => '3D Design & Digital Asset Creation',
                'gambar' => '3d-asset-creation.jpeg',
                'mentor' => 'Geralt of Rivia',
                'platform' => 'Discord Studio',
                'waktu' => '2027-01-05 20:00:00',
                'kategori' => '3D Design',
                'deskripsi' => 'Fictional Guest Mentor: Geralt of Rivia (The Witcher). Dasar pemodelan 3D, material permukaan, dan penyiapan aset visual.',
                'durasi' => '3 Jam',
                'biaya' => 185000,
                'level' => 'Beginner',
            ],
            [
                'tema' => 'Brutalist Graphic Poster Composition',
                'gambar' => 'graphic-poster.jpeg',
                'mentor' => 'Alucard',
                'platform' => 'Zoom Studio',
                'waktu' => '2027-01-08 19:00:00',
                'kategori' => 'Graphic Design',
                'deskripsi' => 'Fictional Guest Mentor: Alucard (Hellsing / Hellsing Ultimate). Eksplorasi poster grafis berani dengan kontras tinggi dan grid tegas.',
                'durasi' => '2 Jam',
                'biaya' => 115000,
                'level' => 'Beginner',
            ],
            [
                'tema' => 'Creative Portfolio Curation & Pitch',
                'gambar' => 'creative-portfolio.jpeg',
                'mentor' => 'Marc Spector',
                'platform' => 'Google Meet',
                'waktu' => '2027-01-10 15:00:00',
                'kategori' => 'Creative Portfolio',
                'deskripsi' => 'Fictional Guest Mentor: Marc Spector (Moon Knight). Kurasi studi kasus kreatif dan pendekatan pemecahan masalah visual.',
                'durasi' => '2 Jam',
                'biaya' => 120000,
                'level' => 'All Levels',
            ],
            [
                'tema' => 'Interface & Experience Design for Visual Showcase',
                'gambar' => 'interface-gallery.jpeg',
                'mentor' => 'Astarion',
                'platform' => 'Zoom Studio',
                'waktu' => '2027-01-12 19:30:00',
                'kategori' => 'Interface & Experience Design',
                'deskripsi' => 'Fictional Guest Mentor: Astarion (Baldur\'s Gate 3). Kategori tambahan untuk merancang antarmuka pameran karya visual yang jelas dan terarah.',
                'durasi' => '2 Jam',
                'biaya' => 110000,
                'level' => 'All Levels',
            ],
        ];

        foreach ($pelatihans as $pelatihan) {
            Pelatihan::updateOrCreate(
                ['tema' => $pelatihan['tema']],
                $pelatihan
            );
        }
    }
}