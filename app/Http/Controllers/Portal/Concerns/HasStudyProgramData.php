<?php

namespace App\Http\Controllers\Portal\Concerns;

trait HasStudyProgramData
{
    /**
     * Data contoh program studi (belum memakai database).
     *
     * @return array<int, array<string, mixed>>
     */
    protected function studyPrograms(): array
    {
        return [
            [
                'slug' => 'teknologi-rekayasa-perangkat-lunak',
                'name' => 'Teknologi Rekayasa Perangkat Lunak',
                'jenjang' => 'D4',
                'jenjang_label' => 'D4 Sarjana Terapan',
                'accreditation' => 'Akreditasi Unggul',
                'accreditation_detail' => 'Akreditasi Unggul BAN-PT',
                'icon' => 'terminal',
                'home_summary' => 'Pengembangan aplikasi enterprise, komputasi awan, dan keamanan sistem informasi.',
                'list_summary' => 'Fokus pada rekayasa aplikasi enterprise, arsitektur cloud, DevOps, dan keamanan sistem informasi modern.',
                'description' => 'Program studi sarjana terapan yang membekali mahasiswa dengan keahlian perancangan arsitektur perangkat lunak skala enterprise, komputasi awan, pengujian otomatis, dan keamanan siber.',
                'duration' => '8 Semester',
                'sks' => '144 SKS',
                'degree' => 'S.Tr.Kom',
                'ratio' => '70% Lab · 30% Teori',
                'certification' => 'BNSP & Cloud Associate',
                'facility_slug' => 'pusat-komputasi-keamanan-siber',
                'careers' => [
                    ['title' => 'Cloud & DevOps Engineer', 'description' => 'Mengelola orkestrasi Kubernetes, infrastruktur cloud, dan pipeline rilis otomatis.'],
                    ['title' => 'Full-Stack Software Engineer', 'description' => 'Membangun layanan API terdistribusi dan antarmuka web modern berkinerja tinggi.'],
                    ['title' => 'Quality Assurance Automation', 'description' => 'Merancang pengujian fungsional, keamanan, dan keandalan aplikasi berbasis otomasi.'],
                    ['title' => 'Cybersecurity Analyst', 'description' => 'Melakukan audit kerentanan sistem, pemantauan jaringan, dan mitigasi risiko siber.'],
                ],
            ],
            [
                'slug' => 'teknik-otomasi-industri',
                'name' => 'Teknik Otomasi Industri',
                'jenjang' => 'D4',
                'jenjang_label' => 'D4 Sarjana Terapan',
                'accreditation' => 'Akreditasi Unggul',
                'accreditation_detail' => 'Akreditasi Unggul BAN-PT',
                'icon' => 'precision_manufacturing',
                'home_summary' => 'Robotika manufaktur, kendali PLC, dan integrasi sistem pabrik pintar berbasis IoT.',
                'list_summary' => 'Penguasaan robotika manufaktur, kendali PLC/SCADA, serta integrasi sistem pabrik pintar berbasis IoT.',
                'description' => 'Program studi sarjana terapan yang menyiapkan engineer otomasi industri untuk merancang, memprogram, dan mengintegrasikan sistem kendali pabrik pintar bersama mitra manufaktur nasional.',
                'duration' => '8 Semester',
                'sks' => '144 SKS',
                'degree' => 'S.Tr.T',
                'ratio' => '70% Lab · 30% Teori',
                'certification' => 'BNSP & Automation Engineer',
                'facility_slug' => 'laboratorium-otomasi-robotika',
                'careers' => [
                    ['title' => 'Automation Engineer', 'description' => 'Merancang dan mengintegrasikan sistem otomasi lini produksi industri.'],
                    ['title' => 'PLC & SCADA Programmer', 'description' => 'Memprogram kendali PLC/SCADA serta antarmuka monitoring proses produksi.'],
                    ['title' => 'Robotics Integrator', 'description' => 'Menginstalasi, mengkalibrasi, dan memelihara sel robotik manufaktur.'],
                    ['title' => 'IoT Systems Engineer', 'description' => 'Menghubungkan mesin pabrik dengan platform analitik dan pemantauan jarak jauh.'],
                ],
            ],
            [
                'slug' => 'akuntansi-sektor-publik',
                'name' => 'Akuntansi Sektor Publik',
                'jenjang' => 'D3',
                'jenjang_label' => 'D3 Ahli Madya',
                'accreditation' => 'Akreditasi Baik Sekali',
                'accreditation_detail' => 'Akreditasi Baik Sekali BAN-PT',
                'icon' => 'account_balance',
                'home_summary' => 'Audit keuangan korporasi, perpajakan digital, dan pelaporan keuangan instansi.',
                'list_summary' => 'Kompetensi audit keuangan korporasi, perpajakan elektronik, serta pelaporan keuangan instansi pemerintahan.',
                'description' => 'Program studi Diploma 3 yang membekali mahasiswa dengan kompetensi penyusunan laporan keuangan, audit internal, perpajakan digital, dan pengelolaan keuangan instansi sektor publik.',
                'duration' => '6 Semester',
                'sks' => '110 SKS',
                'degree' => 'A.Md.Ak',
                'ratio' => '60% Praktik · 40% Teori',
                'certification' => 'BNSP & Brevet Pajak A/B',
                'facility_slug' => 'perpustakaan-ruang-kolaborasi',
                'careers' => [
                    ['title' => 'Auditor Pemerintah', 'description' => 'Melaksanakan audit kinerja dan kepatuhan pada instansi pemerintah daerah maupun pusat.'],
                    ['title' => 'Staf Akuntansi & Pelaporan', 'description' => 'Menyusun laporan keuangan berbasis SAP dan standar akuntansi pemerintahan.'],
                    ['title' => 'Analis Perpajakan Digital', 'description' => 'Mengelola pelaporan pajak elektronik serta rekonsiliasi kewajiban perpajakan.'],
                    ['title' => 'Bendahara & Verifikator', 'description' => 'Memverifikasi bukti transaksi dan mengendalikan arus kas organisasi sektor publik.'],
                ],
            ],
            [
                'slug' => 'manajemen-pemasaran-digital',
                'name' => 'Manajemen Pemasaran Digital',
                'jenjang' => 'D4',
                'jenjang_label' => 'D4 Sarjana Terapan',
                'accreditation' => 'Akreditasi Baik Sekali',
                'accreditation_detail' => 'Akreditasi Baik Sekali BAN-PT',
                'icon' => 'campaign',
                'home_summary' => 'Strategi perdagangan elektronik, analitik pasar, dan manajemen merek bisnis modern.',
                'list_summary' => 'Strategi perdagangan elektronik, analitik perilaku konsumen digital, dan pengelolaan kampanye bisnis modern.',
                'description' => 'Program studi sarjana terapan yang memadukan strategi pemasaran, analitik data konsumen, pengelolaan kanal perdagangan elektronik, dan manajemen merek di era bisnis digital.',
                'duration' => '8 Semester',
                'sks' => '144 SKS',
                'degree' => 'S.Tr.Bns',
                'ratio' => '60% Praktik · 40% Teori',
                'certification' => 'BNSP & Digital Marketing',
                'facility_slug' => 'perpustakaan-ruang-kolaborasi',
                'careers' => [
                    ['title' => 'Performance Marketing Specialist', 'description' => 'Merencanakan dan mengoptimalkan kampanye digital berbasis data kinerja.'],
                    ['title' => 'E-commerce Manager', 'description' => 'Mengelola operasional toko daring, katalog produk, dan pengalaman pelanggan.'],
                    ['title' => 'Digital Brand Strategist', 'description' => 'Menyusun identitas merek dan strategi konten lintas kanal digital.'],
                    ['title' => 'Market Research Analyst', 'description' => 'Menganalisis perilaku konsumen dan tren pasar untuk keputusan bisnis.'],
                ],
            ],
            [
                'slug' => 'teknik-elektronika-instrumentasi',
                'name' => 'Teknik Elektronika & Instrumentasi',
                'jenjang' => 'D3',
                'jenjang_label' => 'D3 Ahli Madya',
                'accreditation' => 'Akreditasi Unggul',
                'accreditation_detail' => 'Akreditasi Unggul BAN-PT',
                'icon' => 'memory',
                'home_summary' => 'Sistem sensor industri, kalibrasi instrumen, dan perawatan perangkat kendali elektronik.',
                'list_summary' => 'Perancangan sistem sensor industri, kalibrasi instrumen proses, dan pemeliharaan perangkat kendali elektronik.',
                'description' => 'Program studi Diploma 3 yang membekali mahasiswa dengan keterampilan merancang rangkaian elektronika, mengkalibrasi instrumen proses industri, dan merawat perangkat kendali elektronik.',
                'duration' => '6 Semester',
                'sks' => '110 SKS',
                'degree' => 'A.Md.T',
                'ratio' => '65% Praktik · 35% Teori',
                'certification' => 'BNSP & Kalibrasi Instrumentasi',
                'facility_slug' => 'laboratorium-otomasi-robotika',
                'careers' => [
                    ['title' => 'Instrumentation Technician', 'description' => 'Memasang, mengkalibrasi, dan merawat instrumen pengukuran proses industri.'],
                    ['title' => 'Electronics Maintenance Engineer', 'description' => 'Mendiagnosis kerusakan dan memperbaiki papan kendali elektronik produksi.'],
                    ['title' => 'Calibration Officer', 'description' => 'Menjamin ketertelusuran hasil pengukuran sesuai standar mutu internasional.'],
                    ['title' => 'Control Panel Assembler', 'description' => 'Merakit dan menguji panel kendali listrik serta sistem instrumentasi.'],
                ],
            ],
            [
                'slug' => 'teknik-energi-terbarukan',
                'name' => 'Teknik Energi Terbarukan',
                'jenjang' => 'D4',
                'jenjang_label' => 'D4 Sarjana Terapan',
                'accreditation' => 'Akreditasi Baik Sekali',
                'accreditation_detail' => 'Akreditasi Baik Sekali BAN-PT',
                'icon' => 'solar_power',
                'home_summary' => 'Rekayasa sistem pembangkit surya, manajemen efisiensi energi industri, dan teknologi penyimpanan daya.',
                'list_summary' => 'Rekayasa sistem pembangkit surya, manajemen efisiensi energi industri, dan teknologi penyimpanan daya.',
                'description' => 'Program studi sarjana terapan yang membekali mahasiswa dengan kemampuan merancang sistem pembangkit energi terbarukan, mengaudit efisiensi energi industri, dan mengelola sistem penyimpanan daya.',
                'duration' => '8 Semester',
                'sks' => '144 SKS',
                'degree' => 'S.Tr.T',
                'ratio' => '70% Lab · 30% Teori',
                'certification' => 'BNSP & Solar PV Technician',
                'facility_slug' => 'laboratorium-otomasi-robotika',
                'careers' => [
                    ['title' => 'Renewable Energy Engineer', 'description' => 'Merancang dan mengawasi instalasi pembangkit energi terbarukan skala industri.'],
                    ['title' => 'Solar PV Designer', 'description' => 'Menghitung kebutuhan dan menggambar tata letak sistem fotovoltaik atap maupun tanah.'],
                    ['title' => 'Energy Auditor', 'description' => 'Mengevaluasi konsumsi energi bangunan dan industri serta merekomendasikan efisiensi.'],
                    ['title' => 'Power Systems Analyst', 'description' => 'Menganalisis keandalan integrasi energi terbarukan ke jaringan listrik.'],
                ],
            ],
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $programs
     * @param  array<string, mixed>  $program
     * @return array<string, mixed>|null
     */
    protected function findStudyProgram(string $slug): ?array
    {
        foreach ($this->studyPrograms() as $program) {
            if ($program['slug'] === $slug) {
                return $program;
            }
        }

        return null;
    }
}
