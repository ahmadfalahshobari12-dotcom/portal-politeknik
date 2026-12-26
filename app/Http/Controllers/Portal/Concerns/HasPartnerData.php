<?php

namespace App\Http\Controllers\Portal\Concerns;

trait HasPartnerData
{
    /**
     * Data contoh mitra industri beserta jumlah lowongan aktifnya.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function partners(): array
    {
        $activeCounts = [];

        foreach ($this->rawInternships() as $job) {
            if ($job['status'] === 'open') {
                $activeCounts[$job['partner_slug']] = ($activeCounts[$job['partner_slug']] ?? 0) + 1;
            }
        }

        $sectors = $this->sectorOptions();
        $cooperations = $this->cooperationDetails();

        $partners = [
            [
                'slug' => 'pt-telkom-indonesia-tbk',
                'initials' => 'TLK',
                'initials_class' => 'bg-deep-navy text-on-deep-navy',
                'short_name' => 'PT Telkom Indonesia Tbk',
                'legal_name' => 'PT Telkom Indonesia (Persero) Tbk',
                'sector_key' => 'Telekomunikasi',
                'city' => 'Bandung, Jawa Barat',
                'since' => 2019,
                'website' => 'https://www.telkom.co.id',
                'cooperations' => ['Magang', 'Riset', 'Kurikulum'],
                'description' => [
                    'Politeknik Nusantara dan PT Telkom Indonesia Tbk menjalin kemitraan strategis jangka panjang untuk menyiapkan talenta digital siap kerja di bidang komputasi awan, rekayasa jaringan, dan pengembangan perangkat lunak skala enterprise.',
                    'Melalui skema kerja sama ini, mahasiswa Program Studi D4 Teknologi Rekayasa Perangkat Lunak dan D4 Teknik Otomasi Industri berkesempatan mengikuti magang terstruktur selama 1 hingga 2 semester (konversi 20 SKS) di Telkom Digital Hub Bandung dengan pendampingan langsung dari praktisi senior.',
                ],
                'metrics' => [
                    ['value' => '145+', 'label' => 'Mahasiswa Magang Tersalurkan'],
                    ['value' => '82%', 'label' => 'Tingkat Serapan Kerja Alumni'],
                    ['value' => '6 Proyek', 'label' => 'Riset Terapan Bersama Dosen'],
                ],
                'office' => 'Jl. Japati No. 1, Bandung, Jawa Barat',
                'focus' => 'Cloud Engineering, DevOps, Network Automation',
                'target_programs' => 'D4 TRPL & D4 Teknik Otomasi Industri',
            ],
            [
                'slug' => 'pt-astra-international-tbk',
                'initials' => 'AST',
                'initials_class' => 'bg-teal-deep text-on-teal-deep',
                'short_name' => 'PT Astra International Tbk',
                'legal_name' => 'PT Astra International Tbk',
                'sector_key' => 'Manufaktur',
                'city' => 'Jakarta Utara, DKI Jakarta',
                'since' => 2017,
                'website' => 'https://www.astra.co.id',
                'cooperations' => ['Magang', 'Rekrutmen', 'Kurikulum'],
                'description' => [
                    'Kemitraan antara Politeknik Nusantara dan PT Astra International Tbk berfokus pada penguatan kompetensi otomasi manufaktur, robotika industri, dan budaya kerja keselamatan di lini produksi.',
                    'Mahasiswa D4 Teknik Otomasi Industri dan D3 Teknik Elektronika & Instrumentasi memperoleh pengalaman langsung menangani sel robotik, pemrograman PLC, serta proyek perbaikan proses produksi bersama instruktur berpengalaman.',
                ],
                'metrics' => [
                    ['value' => '120+', 'label' => 'Mahasiswa Magang Tersalurkan'],
                    ['value' => '88%', 'label' => 'Tingkat Serapan Kerja Alumni'],
                    ['value' => '4 Proyek', 'label' => 'Riset Terapan Bersama Dosen'],
                ],
                'office' => 'Jl. Gaya Motor Raya No. 8, Sunter, Jakarta Utara',
                'focus' => 'Automation & Robotics, Lean Manufacturing, Quality Engineering',
                'target_programs' => 'D4 Teknik Otomasi Industri & D3 Teknik Elektronika',
            ],
            [
                'slug' => 'pt-bank-mandiri-persero-tbk',
                'initials' => 'MDR',
                'initials_class' => 'bg-deep-navy text-on-deep-navy',
                'short_name' => 'PT Bank Mandiri (Persero) Tbk',
                'legal_name' => 'PT Bank Mandiri (Persero) Tbk',
                'sector_key' => 'Perbankan',
                'city' => 'Jakarta Selatan, DKI Jakarta',
                'since' => 2020,
                'website' => 'https://www.bankmandiri.co.id',
                'cooperations' => ['Magang', 'Rekrutmen'],
                'description' => [
                    'PT Bank Mandiri (Persero) Tbk bersama Politeknik Nusantara mengembangkan jalur karier lulusan di bidang audit internal, manajemen risiko, dan operasional perbankan digital.',
                    'Peserta magang D3 Akuntansi Sektor Publik dan D4 Manajemen Pemasaran Digital dilibatkan dalam penelaahan laporan keuangan, simulasi mitigasi risiko, serta proyek peningkatan pengalaman nasabah digital.',
                ],
                'metrics' => [
                    ['value' => '64+', 'label' => 'Mahasiswa Magang Tersalurkan'],
                    ['value' => '76%', 'label' => 'Tingkat Serapan Kerja Alumni'],
                    ['value' => '3 Proyek', 'label' => 'Riset Terapan Bersama Dosen'],
                ],
                'office' => 'Jl. Jenderal Gatot Subroto Kav. 36-38, Jakarta Selatan',
                'focus' => 'Financial Audit, Risk Management, Digital Banking Operations',
                'target_programs' => 'D3 Akuntansi Sektor Publik & D4 Manajemen Pemasaran Digital',
            ],
            [
                'slug' => 'pt-schneider-electric-indonesia',
                'initials' => 'SCH',
                'initials_class' => 'bg-teal-deep text-on-teal-deep',
                'short_name' => 'PT Schneider Electric Indonesia',
                'legal_name' => 'PT Schneider Electric Indonesia',
                'sector_key' => 'Energi',
                'city' => 'Cikarang, Jawa Barat',
                'since' => 2021,
                'website' => 'https://www.se.com/id/id/',
                'cooperations' => ['Magang', 'Riset', 'Kurikulum'],
                'description' => [
                    'Kerja sama dengan PT Schneider Electric Indonesia menghadirkan pembelajaran sistem manajemen energi, otomasi bangunan, dan SCADA industri yang selaras dengan kebutuhan transisi energi nasional.',
                    'Mahasiswa D4 Teknik Energi Terbarukan dan D4 Teknik Otomasi Industri mengikuti magang terstruktur di fasilitas produksi Cikarang serta terlibat dalam pengujian solusi efisiensi energi bersama tim engineer perusahaan.',
                ],
                'metrics' => [
                    ['value' => '48+', 'label' => 'Mahasiswa Magang Tersalurkan'],
                    ['value' => '80%', 'label' => 'Tingkat Serapan Kerja Alumni'],
                    ['value' => '5 Proyek', 'label' => 'Riset Terapan Bersama Dosen'],
                ],
                'office' => 'Kawasan Industri Jababeka, Cikarang, Jawa Barat',
                'focus' => 'SCADA, Energy Management, Industrial Automation',
                'target_programs' => 'D4 Teknik Energi Terbarukan & D4 Teknik Otomasi Industri',
            ],
            [
                'slug' => 'pt-goto-gojek-tokopedia-tbk',
                'initials' => 'GTO',
                'initials_class' => 'bg-deep-navy text-on-deep-navy',
                'short_name' => 'PT GoTo Gojek Tokopedia Tbk',
                'legal_name' => 'PT GoTo Gojek Tokopedia Tbk',
                'sector_key' => 'Digital',
                'city' => 'Jakarta Pusat, DKI Jakarta',
                'since' => 2022,
                'website' => 'https://www.goto.com',
                'cooperations' => ['Magang', 'Rekrutmen', 'Riset'],
                'description' => [
                    'Kemitraan bersama PT GoTo Gojek Tokopedia Tbk membuka ruang belajar penerapan analitik data, pemasaran kinerja, dan operasional produk digital pada skala ekosistem nasional.',
                    'Mahasiswa D4 Manajemen Pemasaran Digital dan D4 Teknologi Rekayasa Perangkat Lunak dapat mengikuti magang hibrida maupun jarak jauh dengan skema mentoring mingguan dan evaluasi proyek berbasis dampak bisnis.',
                ],
                'metrics' => [
                    ['value' => '38+', 'label' => 'Mahasiswa Magang Tersalurkan'],
                    ['value' => '79%', 'label' => 'Tingkat Serapan Kerja Alumni'],
                    ['value' => '4 Proyek', 'label' => 'Riset Terapan Bersama Dosen'],
                ],
                'office' => 'Jl. Raya Asrama No. 8, Jakarta Pusat',
                'focus' => 'Performance Marketing, Data Analytics, Product Operations',
                'target_programs' => 'D4 Manajemen Pemasaran Digital & D4 TRPL',
            ],
            [
                'slug' => 'pt-pertamina-hulu-energi',
                'initials' => 'PHE',
                'initials_class' => 'bg-teal-deep text-on-teal-deep',
                'short_name' => 'PT Pertamina Hulu Energi',
                'legal_name' => 'PT Pertamina Hulu Energi',
                'sector_key' => 'Energi',
                'city' => 'Jakarta Selatan, DKI Jakarta',
                'since' => 2018,
                'website' => 'https://phe.pertamina.com',
                'cooperations' => ['Magang', 'Riset'],
                'description' => [
                    'Politeknik Nusantara dipercaya PT Pertamina Hulu Energi sebagai mitra penyiapan teknisi instrumentasi dan kendali proses yang siap bekerja dengan standar keselamatan industri migas.',
                    'Program magang mencakup pendampingan kalibrasi instrumen, pemahaman sistem kendali terdistribusi, serta studi efisiensi energi di fasilitas operasi perusahaan.',
                ],
                'metrics' => [
                    ['value' => '52+', 'label' => 'Mahasiswa Magang Tersalurkan'],
                    ['value' => '74%', 'label' => 'Tingkat Serapan Kerja Alumni'],
                    ['value' => '2 Proyek', 'label' => 'Riset Terapan Bersama Dosen'],
                ],
                'office' => 'Jl. TB Simatupang Kav. 99, Jakarta Selatan',
                'focus' => 'Instrumentation & Control, HSE Engineering, Energy Efficiency',
                'target_programs' => 'D3 Teknik Elektronika & Instrumentasi serta D4 Teknik Energi Terbarukan',
            ],
        ];

        return array_map(function (array $partner) use ($sectors, $cooperations, $activeCounts): array {
            $partner['sector_label'] = $sectors[$partner['sector_key']] ?? $partner['sector_key'];
            $partner['active_vacancies'] = $activeCounts[$partner['slug']] ?? 0;
            $partner['cooperation_items'] = array_map(
                fn (string $key): array => ['key' => $key] + $cooperations[$key],
                $partner['cooperations']
            );

            return $partner;
        }, $partners);
    }

    /**
     * @return array<string, mixed>|null
     */
    protected function findPartner(string $slug): ?array
    {
        foreach ($this->partners() as $partner) {
            if ($partner['slug'] === $slug) {
                return $partner;
            }
        }

        return null;
    }
}
