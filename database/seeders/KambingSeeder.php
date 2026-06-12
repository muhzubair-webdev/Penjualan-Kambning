<?php

namespace Database\Seeders;

use App\Models\Kambing;
use Illuminate\Database\Seeder;

class KambingSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'jenis' => 'Etawa Super',
                'berat' => 45,
                'umur' => '1.5 Tahun',
                'harga' => 3500000,
                'deskripsi' => 'Kambing Etawa Super unggulan dengan postur tubuh besar dan sehat. Cocok untuk qurban dan aqiqah.',
                'status' => 'tersedia',
            ],
            [
                'jenis' => 'Jawarandu',
                'berat' => 38,
                'umur' => '1 Tahun',
                'harga' => 2800000,
                'deskripsi' => 'Kambing Jawarandu hasil persilangan berkualitas. Pertumbuhan cepat dan daging berkualitas.',
                'status' => 'tersedia',
            ],
            [
                'jenis' => 'Boer Pedaging',
                'berat' => 55,
                'umur' => '2 Tahun',
                'harga' => 5200000,
                'deskripsi' => 'Kambing Boer premium dengan daging tebal. Trah impor asli dengan kualitas terbaik.',
                'status' => 'tersedia',
            ],
            [
                'jenis' => 'Kacang',
                'berat' => 25,
                'umur' => '8 Bulan',
                'harga' => 2100000,
                'deskripsi' => 'Kambing Kacang lokal yang tangguh dan mudah perawatan. Sangat cocok untuk aqiqah.',
                'status' => 'tersedia',
            ],
            [
                'jenis' => 'Etawa Senduro',
                'berat' => 50,
                'umur' => '1.8 Tahun',
                'harga' => 4200000,
                'deskripsi' => 'Kambing Etawa Senduro dari Lumajang. Bulu lebat dan tubuh gagah. Ideal untuk qurban.',
                'status' => 'tersedia',
            ],
            [
                'jenis' => 'Jawarandu Premium',
                'berat' => 42,
                'umur' => '1.3 Tahun',
                'harga' => 3200000,
                'deskripsi' => 'Kambing Jawarandu grade premium dengan bobot ideal. Vaksinasi lengkap.',
                'status' => 'tersedia',
            ],
            [
                'jenis' => 'Boer Cross',
                'berat' => 48,
                'umur' => '1.5 Tahun',
                'harga' => 4500000,
                'deskripsi' => 'Hasil persilangan Boer dengan kambing lokal. Kombinasi daging tebal dan ketahanan tubuh.',
                'status' => 'tersedia',
            ],
            [
                'jenis' => 'Etawa',
                'berat' => 35,
                'umur' => '10 Bulan',
                'harga' => 2600000,
                'deskripsi' => 'Kambing Etawa muda dengan potensi pertumbuhan tinggi. Sehat dan aktif.',
                'status' => 'terjual',
            ],
        ];

        foreach ($data as $item) {
            Kambing::create($item);
        }
    }
}
