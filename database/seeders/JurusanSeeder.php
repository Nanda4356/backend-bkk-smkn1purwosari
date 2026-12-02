<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use Illuminate\Database\Seeder;

class JurusanSeeder extends Seeder
{
    public function run(): void
    {
        $daftarJurusan = [
            'RPL' => 'Rekayasa Perangkat Lunak',
            'TKJ' => 'Teknik Komputer dan Jaringan',
            'DKV' => 'Desain Komunikasi Visual',
            'MKT' => 'Mekatronika',
            'TL' => 'Teknik Pengelasan',
            'TPM' => 'Teknik Pemesinan',
            'TKR' => 'Teknik Kendaraan Ringan',
            'TBKR' => 'Teknik Bodi Kendaraan Ringan',
            'APHP' => 'Agribisnis Pengolahan Hasil Pertanian',
            'ATPH' => 'Agribisnis Tanaman Pangan dan Hortikultura',
        ];

        foreach ($daftarJurusan as $kode => $nama) {
            Jurusan::updateOrCreate(
                ['kode' => $kode],
                ['nama' => $nama]
            );
        }
    }
}