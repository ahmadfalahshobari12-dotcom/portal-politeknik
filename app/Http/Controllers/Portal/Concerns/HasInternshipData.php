<?php

namespace App\Http\Controllers\Portal\Concerns;

trait HasInternshipData
{
    /**
     * Data dasar lowongan magang sebelum dilengkapi informasi mitra.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function rawInternships(): array
    {
        return [
            [
                'slug' => 'junior-cloud-engineer-intern',
                'title' => 'Junior Cloud Engineer Intern',
                'partner_slug' => 'pt-telkom-indonesia-tbk',
                'mode' => 'hybrid',
                'status' => 'open',
                'location_city' => 'Bandung',
                'location_full' => 'Bandung, Jawa Barat',
                'duration' => '6 Bulan',
                'quota' => 6,
                'allowance_full' => 'Rp 2.500.000 / bln',
                'allowance_short' => 'Rp 2,5 jt/bln',
                'deadline' => '2027-01-20',
                'posted' => '2026-12-20',
                'summary' => 'Membantu pengelolaan infrastruktur kontainer Kubernetes, pemantauan layanan cloud, dan otomasi deployment CI/CD.',
                'intro' => 'Bergabung bersama tim Cloud Infrastructure di Telkom Digital Hub Bandung untuk membangun, memantau, dan mengotomatisasi layanan komputasi awan berstandar enterprise.',
                'description_intro' => 'Selama program magang berlangsung, peserta akan terlibat langsung dalam siklus operasional infrastruktur cloud bersama mentor engineer senior:',
                'responsibilities' => [
                    'Membantu konfigurasi dan pemeliharaan klaster kontainer Docker serta Kubernetes di lingkungan staging dan produksi.',
                    'Mengembangkan pipeline CI/CD otomatis menggunakan GitLab CI untuk mempercepat rilis aplikasi internal.',
                    'Memantau metrik performa server, latensi jaringan, dan log keamanan melalui dasbor observability.',
                    'Menyusun dokumentasi arsitektur infrastruktur dan laporan progres mingguan untuk evaluasi dosen pembimbing.',
                ],
                'requirements' => [
                    'Mahasiswa aktif Politeknik Nusantara minimal semester 5 pada Program Studi D4 Teknologi Rekayasa Perangkat Lunak atau setara.',
                    'Memiliki IPK sementara minimal 3,00 dari skala 4,00 dan memperoleh rekomendasi Ketua Program Studi.',
                    'Memahami dasar sistem operasi Linux, jaringan komputer (TCP/IP, DNS, HTTP), serta kontrol versi Git.',
                    'Nilai tambah apabila memiliki proyek portofolio Docker, Kubernetes, atau sertifikasi dasar komputasi awan.',
                ],
                'apply_url' => 'https://www.telkom.co.id/karir',
                'apply_email' => null,
            ],
            [
                'slug' => 'plc-automation-intern',
                'title' => 'PLC Automation Intern',
                'partner_slug' => 'pt-astra-international-tbk',
                'mode' => 'onsite',
                'status' => 'open',
                'location_city' => 'Karawang',
                'location_full' => 'Karawang, Jawa Barat',
                'duration' => '6 Bulan',
                'quota' => 8,
                'allowance_full' => 'Rp 2.800.000 / bln',
                'allowance_short' => 'Rp 2,8 jt/bln',
                'deadline' => '2027-01-28',
                'posted' => '2026-12-19',
                'summary' => 'Memprogram dan memelihara sistem kendali PLC serta sel robotik pada lini produksi manufaktur.',
                'intro' => 'Bergabung dengan tim Engineering PT Astra International Tbk di Karawang untuk mendukung keandalan sistem otomasi lini produksi kendaraan.',
                'description_intro' => 'Peserta magang akan bekerja bersama teknisi dan engineer senior dalam siklus perawatan serta peningkatan sistem kendali produksi:',
                'responsibilities' => [
                    'Memprogram dan memodifikasi logika PLC pada lini perakitan serta melakukan uji fungsi sebelum serah terima.',
                    'Membantu perawatan preventif sel robotik, konveyor, dan panel kendali listrik di area produksi.',
                    'Menganalisis data downtime mesin dan mengusulkan perbaikan berkelanjutan bersama tim lean manufacturing.',
                    'Mendokumentasikan perubahan parameter mesin serta menyusun laporan mingguan kepada pembimbing lapangan.',
                ],
                'requirements' => [
                    'Mahasiswa aktif Politeknik Nusantara minimal semester 5 Program Studi D4 Teknik Otomasi Industri atau D3 Teknik Elektronika & Instrumentasi.',
                    'Memiliki IPK sementara minimal 3,00 dari skala 4,00 dan memperoleh rekomendasi Ketua Program Studi.',
                    'Memahami dasar pemrograman PLC (ladder diagram), kelistrikan industri, dan prinsip keselamatan kerja K3.',
                    'Bersedia bekerja penuh waktu di Karawang dengan sistem kerja on-site selama masa magang.',
                ],
                'apply_url' => null,
                'apply_email' => 'rekrutmen@astra.co.id',
            ],
            [
                'slug' => 'financial-audit-trainee',
                'title' => 'Financial Audit Trainee',
                'partner_slug' => 'pt-bank-mandiri-persero-tbk',
                'mode' => 'hybrid',
                'status' => 'open',
                'location_city' => 'Jakarta Selatan',
                'location_full' => 'Jakarta Selatan, DKI Jakarta',
                'duration' => '5 Bulan',
                'quota' => 4,
                'allowance_full' => 'Rp 2.400.000 / bln',
                'allowance_short' => 'Rp 2,4 jt/bln',
                'deadline' => '2027-02-05',
                'posted' => '2026-12-15',
                'summary' => 'Mendukung pelaksanaan audit internal, penelaahan laporan keuangan, dan evaluasi pengendalian risiko perbankan.',
                'intro' => 'Bergabung dengan tim Internal Audit di kantor pusat Bank Mandiri Jakarta untuk mempelajari tata kelola audit perbankan modern.',
                'description_intro' => 'Peserta magang akan mendampingi auditor senior dalam penugasan assurance serta penguatan pengendalian internal:',
                'responsibilities' => [
                    'Membantu penyusunan kertas kerja audit dan verifikasi dokumen transaksi operasional cabang.',
                    'Menelaah kesesuaian pelaporan keuangan dengan prosedur internal serta ketentuan regulator.',
                    'Mengikuti simulasi evaluasi risiko proses digital banking bersama tim risk management.',
                    'Menyusun ringkasan temuan dan rekomendasi perbaikan untuk dipresentasikan kepada pembimbing.',
                ],
                'requirements' => [
                    'Mahasiswa aktif Politeknik Nusantara minimal semester 4 Program Studi D3 Akuntansi Sektor Publik atau D4 Manajemen Pemasaran Digital.',
                    'Memiliki IPK sementara minimal 3,00 dari skala 4,00 dan memperoleh rekomendasi Ketua Program Studi.',
                    'Memahami siklus akuntansi, dasar audit, serta kemampuan analisis data menggunakan spreadsheet.',
                    'Memiliki kemampuan komunikasi tertulis yang baik dan sanggup mematuhi kode etik kerahasiaan perbankan.',
                ],
                'apply_url' => 'https://www.bankmandiri.co.id/karir',
                'apply_email' => null,
            ],
            [
                'slug' => 'performance-marketing-intern',
                'title' => 'Performance Marketing Intern',
                'partner_slug' => 'pt-goto-gojek-tokopedia-tbk',
                'mode' => 'remote',
                'status' => 'open',
                'location_city' => 'Jakarta Pusat',
                'location_full' => 'Jakarta Pusat (WFH)',
                'duration' => '6 Bulan',
                'quota' => 5,
                'allowance_full' => 'Rp 3.000.000 / bln',
                'allowance_short' => 'Rp 3,0 jt/bln',
                'deadline' => '2027-02-12',
                'posted' => '2026-12-12',
                'summary' => 'Mengelola kampanye pemasaran digital, menganalisis kinerja kanal, dan mengoptimalkan akuisisi pengguna.',
                'intro' => 'Bergabung dengan tim Growth Marketing GoTo secara jarak jauh untuk merancang, menjalankan, dan mengevaluasi kampanye digital berskala nasional.',
                'description_intro' => 'Peserta magang akan terlibat dalam siklus kampanye pemasaran berbasis data bersama tim performance marketing:',
                'responsibilities' => [
                    'Menyusun rencana media dan materi kampanye untuk kanal media sosial serta pencarian berbayar.',
                    'Memantau metrik akuisisi, konversi, dan retensi pengguna melalui dasbor analitik.',
                    'Melakukan uji A/B pada variasi konten dan halaman pendaratan untuk meningkatkan konversi.',
                    'Menyajikan laporan kinerja kampanye mingguan kepada mentor dan pemangku kepentingan terkait.',
                ],
                'requirements' => [
                    'Mahasiswa aktif Politeknik Nusantara minimal semester 5 Program Studi D4 Manajemen Pemasaran Digital atau D4 Teknologi Rekayasa Perangkat Lunak.',
                    'Memiliki IPK sementara minimal 3,00 dari skala 4,00 dan memperoleh rekomendasi Ketua Program Studi.',
                    'Memahami dasar pemasaran digital, analitik web, serta mampu mengolah data menggunakan spreadsheet.',
                    'Memiliki perangkat kerja dan koneksi internet yang memadai untuk bekerja jarak jauh selama masa magang.',
                ],
                'apply_url' => 'https://www.goto.com/careers',
                'apply_email' => null,
            ],
            [
                'slug' => 'scada-energy-systems-intern',
                'title' => 'SCADA & Energy Systems Intern',
                'partner_slug' => 'pt-schneider-electric-indonesia',
                'mode' => 'onsite',
                'status' => 'open',
                'location_city' => 'Cikarang',
                'location_full' => 'Cikarang, Jawa Barat',
                'duration' => '6 Bulan',
                'quota' => 5,
                'allowance_full' => 'Rp 2.600.000 / bln',
                'allowance_short' => 'Rp 2,6 jt/bln',
                'deadline' => '2027-02-18',
                'posted' => '2026-12-09',
                'summary' => 'Mendukung integrasi sistem SCADA dan pemantauan efisiensi energi pada fasilitas produksi.',
                'intro' => 'Bergabung dengan tim Energy Management PT Schneider Electric Indonesia di Cikarang untuk mengembangkan solusi pemantauan energi industri.',
                'description_intro' => 'Peserta magang akan mendampingi engineer dalam pengujian dan implementasi solusi otomasi serta efisiensi energi:',
                'responsibilities' => [
                    'Membantu konfigurasi perangkat dan antarmuka SCADA untuk pemantauan konsumsi energi fasilitas.',
                    'Mengumpulkan serta menganalisis data beban listrik untuk mengidentifikasi peluang penghematan energi.',
                    'Mendukung pengujian fungsi panel otomasi sebelum diserahkan kepada pelanggan industri.',
                    'Menyusun dokumentasi teknis dan laporan hasil pengujian bersama tim proyek.',
                ],
                'requirements' => [
                    'Mahasiswa aktif Politeknik Nusantara minimal semester 5 Program Studi D4 Teknik Energi Terbarukan atau D4 Teknik Otomasi Industri.',
                    'Memiliki IPK sementara minimal 3,00 dari skala 4,00 dan memperoleh rekomendasi Ketua Program Studi.',
                    'Memahami dasar sistem tenaga listrik, instrumentasi, serta konsep jaringan komunikasi industri.',
                    'Bersedia ditempatkan di Cikarang dengan sistem kerja on-site dan mengikuti prosedur keselamatan kerja.',
                ],
                'apply_url' => null,
                'apply_email' => 'hr.indonesia@se.com',
            ],
            [
                'slug' => 'instrumentation-control-intern',
                'title' => 'Instrumentation & Control Intern',
                'partner_slug' => 'pt-pertamina-hulu-energi',
                'mode' => 'onsite',
                'status' => 'closed',
                'location_city' => 'Jakarta Selatan',
                'location_full' => 'Jakarta Selatan, DKI Jakarta',
                'duration' => '6 Bulan',
                'quota' => 3,
                'allowance_full' => 'Rp 3.200.000 / bln',
                'allowance_short' => 'Rp 3,2 jt/bln',
                'deadline' => '2026-12-15',
                'posted' => '2026-11-10',
                'summary' => 'Mendukung kalibrasi instrumen dan pemeliharaan sistem kendali proses di fasilitas operasi migas.',
                'intro' => 'Program magang ini membuka kesempatan bagi mahasiswa untuk mendalami instrumentasi proses dan sistem kendali di lingkungan operasi PT Pertamina Hulu Energi.',
                'description_intro' => 'Peserta magang akan mendampingi teknisi instrumentasi dalam kegiatan pemeliharaan dan keselamatan operasi:',
                'responsibilities' => [
                    'Membantu kalibrasi transmitter tekanan, suhu, dan aliran sesuai prosedur mutu perusahaan.',
                    'Mendampingi pemeriksaan berkala panel kendali dan sistem shutdown keselamatan.',
                    'Mencatat hasil pengukuran serta memperbarui basis data pemeliharaan instrumen.',
                    'Menerapkan prosedur HSE dan izin kerja sebelum melakukan aktivitas di area operasi.',
                ],
                'requirements' => [
                    'Mahasiswa aktif Politeknik Nusantara minimal semester 5 Program Studi D3 Teknik Elektronika & Instrumentasi atau D4 Teknik Energi Terbarukan.',
                    'Memiliki IPK sementara minimal 3,00 dari skala 4,00 dan memperoleh rekomendasi Ketua Program Studi.',
                    'Memahami prinsip pengukuran instrumentasi proses dan membaca diagram instrumentasi (P&ID).',
                    'Bersedia bekerja on-site di Jakarta Selatan serta mematuhi seluruh aturan keselamatan operasi migas.',
                ],
                'apply_url' => null,
                'apply_email' => 'rekrutmen@phe.pertamina.com',
            ],
        ];
    }

    /**
     * Lowongan yang sudah dilengkapi data mitra (setara eager loading "with('partner')"),
     * label mode kerja, status, dan tautan lamaran resmi.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function internships(): array
    {
        $partners = [];

        foreach ($this->partners() as $partner) {
            $partners[$partner['slug']] = $partner;
        }

        $modes = $this->workModes();
        $statuses = $this->vacancyStatuses();

        $jobs = array_map(function (array $job) use ($partners, $modes, $statuses): array {
            $mode = $modes[$job['mode']];
            $status = $statuses[$job['status']];
            $isOpen = $job['status'] === 'open';

            $job['partner'] = $partners[$job['partner_slug']] ?? null;
            $job['is_open'] = $isOpen;
            $job['mode_label'] = $mode['label'];
            $job['mode_badge'] = $mode['badge'];
            $job['status_label'] = $status['label'];
            $job['status_badge'] = $status['badge'];
            $job['deadline_short'] = $this->dateShort($job['deadline']);
            $job['deadline_long'] = $this->dateLong($job['deadline']);
            $job['quota_label'] = $job['quota'].' Kuota';
            $job['quota_full'] = $job['quota'].' Mahasiswa';
            $job['apply_href'] = $isOpen ? ($job['apply_url'] ?? 'mailto:'.$job['apply_email']) : null;
            $job['apply_external'] = $isOpen && $job['apply_url'] !== null;
            $job['apply_channel'] = $job['apply_url'] !== null
                ? parse_url($job['apply_url'], PHP_URL_HOST)
                : $job['apply_email'];

            return $job;
        }, $this->rawInternships());

        usort($jobs, function (array $a, array $b): int {
            if ($a['is_open'] !== $b['is_open']) {
                return $a['is_open'] ? -1 : 1;
            }

            return $a['is_open']
                ? strcmp($a['deadline'], $b['deadline'])
                : strcmp($b['posted'], $a['posted']);
        });

        return $jobs;
    }

    /**
     * @return array<string, mixed>|null
     */
    protected function findInternship(string $slug): ?array
    {
        foreach ($this->internships() as $job) {
            if ($job['slug'] === $slug) {
                return $job;
            }
        }

        return null;
    }

    /**
     * Lowongan terbuka terbaru untuk sorotan beranda.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function latestOpenInternships(int $limit = 4): array
    {
        $open = array_values(array_filter($this->internships(), fn (array $job): bool => $job['is_open']));

        usort($open, fn (array $a, array $b): int => strcmp($b['posted'], $a['posted']));

        return array_slice($open, 0, $limit);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function internshipsByPartner(string $partnerSlug, bool $onlyOpen = true): array
    {
        return array_values(array_filter($this->internships(), function (array $job) use ($partnerSlug, $onlyOpen): bool {
            return $job['partner_slug'] === $partnerSlug && (! $onlyOpen || $job['is_open']);
        }));
    }
}
