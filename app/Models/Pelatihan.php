<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Pelatihan extends Model
{
    use HasFactory;

    protected $table = 'pelatihans';

    protected $primaryKey = 'id_pelatihan';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'gambar',
        'tema',
        'mentor',
        'platform',
        'waktu',
        'kategori',
        'deskripsi',
        'durasi',
        'biaya',
        'level',
    ];

    protected function casts(): array
    {
        return [
            'waktu' => 'datetime',
            'biaya' => 'integer',
        ];
    }

    public function getImageUrlAttribute(): string
    {
        if (empty($this->gambar)) {
            return asset('images/pelatihans/digital-illustration.jpg');
        }

        $path = ltrim($this->gambar, '/');

        if (str_starts_with($path, 'uploads/')) {
            return asset('storage/' . $path);
        }

        return asset('images/pelatihans/' . basename($path));
    }
}
