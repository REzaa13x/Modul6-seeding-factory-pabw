<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Perpustakaan;
use App\Models\Buku;

class PerpustakaanSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            $perpustakaan = Perpustakaan::create([
                'nama' => 'Perpustakaan ' . $i,
                'alamat' => 'Jalan Pendidikan No.' . $i,
            ]);

            for ($j = 1; $j <= 5; $j++) {
                Buku::create([
                    'judul' => 'Buku ' . $j . ' dari ' . $perpustakaan->nama,
                    'penulis' => 'Penulis ' . $j,
                    'tahun_terbit' => 2010 + $j,
                    'perpustakaan_id' => $perpustakaan->id,
                ]);
            }
        }
    }
}

