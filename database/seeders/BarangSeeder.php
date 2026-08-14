<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Barang;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'nama_barang' => 'Laptop ThinkPad X1 Carbon',
                'kategori' => 'Elektronik',
                'merk' => 'Lenovo',
                'jumlah' => 15,
                'kondisi' => 'Baik',
                'lokasi' => 'Ruang Lab Komputer 1',
                'tanggal_masuk' => '2025-01-15',
                'keterangan' => 'Digunakan untuk praktikum pemrograman.',
                'foto_barang' => 'https://images.unsplash.com/photo-1588872657578-7efd1f1555ed?w=400&q=80'
            ],
            [
                'nama_barang' => 'Proyektor EB-E500',
                'kategori' => 'Elektronik',
                'merk' => 'Epson',
                'jumlah' => 6,
                'kondisi' => 'Baik',
                'lokasi' => 'Ruang Server & Gudang A',
                'tanggal_masuk' => '2025-02-10',
                'keterangan' => 'Proyektor HDMI 3300 Lumens.',
                'foto_barang' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=400&q=80'
            ],
            [
                'nama_barang' => 'Printer LaserJet Pro',
                'kategori' => 'Elektronik',
                'merk' => 'HP',
                'jumlah' => 3,
                'kondisi' => 'Rusak Ringan',
                'lokasi' => 'Ruang Tata Usaha',
                'tanggal_masuk' => '2024-11-20',
                'keterangan' => 'Paper jam pada roller kertas.',
                'foto_barang' => 'https://images.unsplash.com/photo-1612815154858-60aa4c59eaa6?w=400&q=80'
            ],
            [
                'nama_barang' => 'Kursi Kerja Ergonomis',
                'kategori' => 'Furniture',
                'merk' => 'Faber',
                'jumlah' => 45,
                'kondisi' => 'Baik',
                'lokasi' => 'Ruang Dosen & Staf',
                'tanggal_masuk' => '2025-01-05',
                'keterangan' => 'Bahan jaring hitam hidrolik.',
                'foto_barang' => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=400&q=80'
            ],
            [
                'nama_barang' => 'AC Split 1.5 PK',
                'kategori' => 'Fasilitas',
                'merk' => 'Daikin',
                'jumlah' => 2,
                'kondisi' => 'Rusak',
                'lokasi' => 'Ruang Aula Utama',
                'tanggal_masuk' => '2023-08-12',
                'keterangan' => 'Freon bocor dan kompresor berisik.',
                'foto_barang' => 'https://images.unsplash.com/photo-1621905251189-08b45d6a269e?w=400&q=80'
            ]
        ];

        foreach ($items as $item) {
            Barang::create($item);
        }
    }
}
