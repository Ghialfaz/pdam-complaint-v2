<?php

namespace Database\Seeders;

use App\Models\KategoriPengaduan;
use Illuminate\Database\Seeder;

class KategoriPengaduanSeeder extends Seeder
{
    public function run()
    {
        $kategori = [
            'Pipa Bocor',
            'Air Keruh / Kotor',
            'Air Tidak Mengalir',
            'Meteran Rusak',
            'Keluhan Tagihan',
            'Lainnya',
        ];

        foreach ($kategori as $nama) {
            KategoriPengaduan::create(['nama_kategori' => $nama]);
        }
    }
}