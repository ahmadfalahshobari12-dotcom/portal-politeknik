<?php

namespace App\Http\Controllers\Portal\Concerns;

trait HasFacilityData
{
    /**
     * Data contoh fasilitas kampus (belum memakai database).
     *
     * @return array<int, array<string, mixed>>
     */
    protected function facilities(): array
    {
        return [
            [
                'slug' => 'laboratorium-otomasi-robotika',
                'name' => 'Laboratorium Otomasi & Robotika',
                'category' => 'Laboratorium Rekayasa',
                'badge' => 'amber',
                'image' => 'images/fasilitas_lab_otomasi.jpg',
                'image_alt' => 'Laboratorium Otomasi dan Robotika Politeknik Nusantara',
                'summary' => 'Dilengkapi lengan robotik 6-axis, trainer PLC industri, dan sistem simulasi lini produksi pintar.',
                'description' => 'Laboratorium Otomasi & Robotika menjadi pusat praktik mahasiswa D4 Teknik Otomasi Industri, D3 Teknik Elektronika & Instrumentasi, dan D4 Teknik Energi Terbarukan. Ruang ini dilengkapi enam unit lengan robotik 6-axis, dua belas trainer PLC/SCADA industri, konveyor mini, serta stasiun simulasi lini produksi pintar yang terhubung ke dasbor IoT kampus.',
                'specs' => [
                    ['icon' => 'precision_manufacturing', 'label' => '6 Lengan Robotik 6-Axis'],
                    ['icon' => 'developer_board', 'label' => '12 Trainer PLC/SCADA'],
                    ['icon' => 'schedule', 'label' => 'Buka 08.00–20.00 WIB'],
                ],
            ],
            [
                'slug' => 'pusat-komputasi-keamanan-siber',
                'name' => 'Pusat Komputasi & Keamanan Siber',
                'detail_title' => 'Pusat Komputasi Awan & Keamanan Siber',
                'category' => 'Laboratorium TI',
                'badge' => 'navy',
                'image' => 'images/fasilitas_data_center.jpg',
                'image_alt' => 'Pusat Komputasi dan Keamanan Siber Politeknik Nusantara',
                'summary' => 'Workstation performa tinggi dan server simulasi jaringan untuk praktik rekayasa perangkat lunak.',
                'description' => 'Berlokasi di Gedung Inovasi Lantai 3 dengan kapasitas 48 workstation spesifikasi tinggi, klaster server virtualisasi lokal, serta perangkat simulasi jaringan terkelola untuk mendukung praktikum harian mahasiswa D4 TRPL.',
                'specs' => [
                    ['icon' => 'desktop_windows', 'label' => '48 Workstation'],
                    ['icon' => 'dns', 'label' => 'Klaster Server Lokal'],
                    ['icon' => 'schedule', 'label' => 'Buka 08.00–20.00 WIB'],
                ],
            ],
            [
                'slug' => 'perpustakaan-ruang-kolaborasi',
                'name' => 'Perpustakaan & Ruang Kolaborasi',
                'category' => 'Penunjang Akademik',
                'badge' => 'teal',
                'image' => 'images/fasilitas_perpustakaan.jpg',
                'image_alt' => 'Perpustakaan Digital dan Ruang Kolaborasi Mahasiswa Politeknik Nusantara',
                'summary' => 'Akses ribuan jurnal teknik terindeks, ruang diskusi kelompok, dan area kerja bersama yang nyaman.',
                'description' => 'Perpustakaan & Ruang Kolaborasi menyediakan lebih dari 12.000 koleksi buku teknik dan jurnal terindeks, akses e-library 24 jam, delapan ruang diskusi kelompok, serta area kerja bersama untuk proyek capstone dan inkubasi bisnis mahasiswa.',
                'specs' => [
                    ['icon' => 'menu_book', 'label' => '12.000+ Koleksi & Jurnal'],
                    ['icon' => 'groups', 'label' => '8 Ruang Diskusi Kolaboratif'],
                    ['icon' => 'schedule', 'label' => 'Buka 07.30–21.00 WIB'],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    protected function findFacility(string $slug): ?array
    {
        foreach ($this->facilities() as $facility) {
            if ($facility['slug'] === $slug) {
                return $facility;
            }
        }

        return null;
    }
}
