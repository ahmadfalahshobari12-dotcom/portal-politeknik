<?php

namespace App\Http\Controllers\Portal\Concerns;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;

trait ProvidesPortalData
{
    /**
     * @return array<int, array<string, string>>
     */
    protected function heroSlides(): array
    {
        return [
            [
                'image' => 'images/hero_vokasi_1.jpg',
                'alt' => 'Mahasiswa Politeknik Nusantara mengoperasikan lengan robotik industri di laboratorium',
                'badge' => 'Terakreditasi Unggul · Link & Match Industri',
                'title' => 'Cetak Talenta Vokasi Siap Kerja & Berdaya Saing Global',
                'subtitle' => 'Kurikulum berbasis proyek industri dengan 70% praktik laboratorium dan program magang terstruktur di lebih dari 140 perusahaan mitra nasional maupun multinasional.',
            ],
            [
                'image' => 'images/hero_vokasi_2.jpg',
                'alt' => 'Mahasiswa rekayasa perangkat lunak berkolaborasi di pusat inovasi kampus',
                'badge' => 'Pusat Inovasi & Sertifikasi Industri',
                'title' => 'Pusat Inovasi Teknologi Terapan & Sertifikasi Industri',
                'subtitle' => 'Kolaborasi riset terapan bersama mitra teknologi terkemuka untuk membekali mahasiswa dengan keahlian digital dan rekayasa mutakhir.',
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function director(): array
    {
        return [
            'name' => 'Dr. Ir. Hendrawan Kusuma, M.T.',
            'role' => 'Direktur Politeknik Nusantara',
            'image' => 'images/direktur_portrait.jpg',
            'image_alt' => 'Dr. Ir. Hendrawan Kusuma, M.T., Direktur Politeknik Nusantara',
            'home_title' => 'Membangun Jembatan Nyata antara Kampus dan Industri',
            'home_excerpt' => 'Selamat datang di Politeknik Nusantara. Sebagai institusi pendidikan tinggi vokasi, kami berkomitmen menyelenggarakan pembelajaran berbasis praktik terapan, sertifikasi kompetensi nasional, serta penempatan magang industri sejak semester awal agar lulusan siap berkontribusi langsung di dunia kerja.',
            'profile_title' => 'Menyiapkan Insan Vokasi Unggul yang Adaptif dan Berintegritas',
            'greeting' => [
                "Assalamu'alaikum warahmatullahi wabarakatuh, salam sejahtera bagi kita semua. Selamat datang di portal resmi Politeknik Nusantara.",
                'Transformasi industri global menuntut ketersediaan sumber daya manusia yang tidak hanya kuat secara konseptual, tetapi juga terampil mengeksekusi solusi rekayasa dan bisnis di lapangan. Sejak berdiri, Politeknik Nusantara merancang ekosistem pembelajaran dengan proporsi 70% praktik terapan dan 30% penguatan teori agar setiap mahasiswa terbiasa bekerja dengan standar industri sejak hari pertama kuliah.',
                'Melalui kemitraan strategis bersama lebih dari 140 perusahaan nasional dan multinasional, kami memastikan kurikulum selalu selaras dengan perkembangan teknologi terkini—mulai dari otomasi pabrik pintar, komputasi awan, hingga tata kelola keuangan digital. Program magang bersertifikat konversi 20 SKS serta uji kompetensi BNSP menjadi jembatan nyata bagi mahasiswa untuk langsung terserap di dunia kerja sebelum wisuda.',
                'Kami mengundang calon mahasiswa, orang tua, serta mitra industri untuk bersama-sama tumbuh dan berkontribusi membangun daya saing bangsa melalui pendidikan vokasi yang berkualitas dan terpercaya.',
            ],
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    protected function history(): array
    {
        return [
            [
                'period' => '2008 — Pendirian',
                'title' => 'Akademi Teknologi Nusantara',
                'description' => 'Didirikan di Kota Malang dengan dua program studi awal jenjang Diploma 3 untuk menjawab kebutuhan tenaga teknisi terampil di kawasan industri Jawa Timur.',
            ],
            [
                'period' => '2016 — Transformasi Politeknik',
                'title' => 'Pembukaan Jenjang Sarjana Terapan',
                'description' => 'Bertransformasi menjadi Politeknik Nusantara dengan penambahan program Sarjana Terapan (D4) serta pendirian Pusat Kemitraan Industri dan Karier.',
            ],
            [
                'period' => '2023–Kini — Akreditasi Unggul',
                'title' => 'Kampus Vokasi Berstandar Global',
                'description' => 'Meraih predikat Akreditasi Unggul BAN-PT dengan lebih dari 140 mitra industri aktif dan tingkat serapan kerja lulusan mencapai 92% dalam enam bulan.',
            ],
        ];
    }

    protected function vision(): string
    {
        return 'Menjadi perguruan tinggi vokasi unggulan yang menghasilkan lulusan kompeten, inovatif, dan berdaya saing global melalui sinergi pendidikan terapan dan kemitraan industri berkelanjutan pada tahun 2035.';
    }

    /**
     * @return array<int, array<string, string>>
     */
    protected function missions(): array
    {
        return [
            [
                'title' => 'Pendidikan Vokasi Berbasis Industri',
                'description' => 'Menyelenggarakan pembelajaran terapan yang mengintegrasikan praktik laboratorium modern, sertifikasi kompetensi nasional, dan magang terstruktur.',
            ],
            [
                'title' => 'Riset Terapan & Inovasi Teknologi',
                'description' => 'Mengembangkan penelitian terapan bersama mitra industri untuk menghadirkan solusi nyata bagi tantangan manufaktur, energi, dan transformasi digital.',
            ],
            [
                'title' => 'Penguatan Jejaring Kemitraan',
                'description' => 'Memperluas kolaborasi penyelarasan kurikulum, rekrutmen langsung, serta pertukaran praktisi pengajar bersama korporasi nasional dan global.',
            ],
            [
                'title' => 'Tata Kelola Akuntabel & Berkelanjutan',
                'description' => 'Menerapkan tata kelola perguruan tinggi yang transparan, berorientasi mutu, serta mendorong pengabdian masyarakat berbasis teknologi tepat guna.',
            ],
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    protected function testimonials(): array
    {
        return [
            [
                'quote' => 'Program magang dua semester di Telkom membuat saya langsung direkrut sebelum wisuda. Materi cloud dan DevOps di laboratorium kampus sangat relevan dengan kebutuhan industri.',
                'name' => 'Nabila Putri, S.Tr.Kom',
                'role' => 'Alumni D4 TRPL · Cloud Engineer',
                'initials' => 'NP',
                'initials_class' => 'bg-deep-navy text-on-deep-navy',
            ],
            [
                'quote' => 'Praktik langsung dengan panel PLC dan lengan robotik di Lab Otomasi memberi bekal teknis yang kuat saat saya menjalani magang di lini produksi Astra.',
                'name' => 'Rizky Hidayat',
                'role' => 'Mahasiswa D4 Otomasi Industri',
                'initials' => 'RH',
                'initials_class' => 'bg-teal-deep text-on-teal-deep',
            ],
            [
                'quote' => 'Sertifikasi kompetensi BNSP dari kampus menjadi nilai tambah utama saat seleksi auditor junior. Dosen pembimbing juga sangat aktif mendampingi.',
                'name' => 'Siti Wulandari, A.Md.Ak',
                'role' => 'Alumni D3 Akuntansi · Auditor',
                'initials' => 'SW',
                'initials_class' => 'bg-deep-navy text-on-deep-navy',
            ],
        ];
    }

    /**
     * Format tanggal panjang Indonesia, mis. "20 Januari 2027".
     */
    protected function dateLong(string $iso): string
    {
        return Carbon::parse($iso)->locale('id')->translatedFormat('j F Y');
    }

    /**
     * Format tanggal ringkas Indonesia, mis. "20 Jan 2027".
     */
    protected function dateShort(string $iso): string
    {
        return Carbon::parse($iso)->locale('id')->translatedFormat('d M Y');
    }

    /**
     * Membersihkan input teks dari query string agar aman ditampilkan kembali.
     */
    protected function clean(?string $value, int $max = 100): string
    {
        $clean = trim(strip_tags((string) $value));

        return mb_substr(preg_replace('/\s+/u', ' ', $clean) ?? '', 0, $max);
    }

    /**
     * @return array<string, array{label: string, icon: string, badge: string}>
     */
    protected function cooperationDetails(): array
    {
        return [
            'Magang' => ['label' => 'Magang Bersertifikat', 'short' => 'Magang', 'icon' => 'work', 'badge' => 'amber'],
            'Rekrutmen' => ['label' => 'Rekrutmen Lulusan', 'short' => 'Rekrutmen', 'icon' => 'person_add', 'badge' => 'navy'],
            'Riset' => ['label' => 'Riset Terapan', 'short' => 'Riset', 'icon' => 'science', 'badge' => 'teal'],
            'Kurikulum' => ['label' => 'Penyelarasan Kurikulum', 'short' => 'Kurikulum', 'icon' => 'menu_book', 'badge' => 'navy'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function sectorOptions(): array
    {
        return [
            'Telekomunikasi' => 'Telekomunikasi & IT',
            'Manufaktur' => 'Otomotif & Manufaktur',
            'Perbankan' => 'Perbankan & Keuangan',
            'Energi' => 'Energi & Otomasi',
            'Digital' => 'Ekosistem Digital',
        ];
    }

    /**
     * @return array<string, array{label: string, badge: string}>
     */
    protected function workModes(): array
    {
        return [
            'onsite' => ['label' => 'On-site', 'badge' => 'teal'],
            'hybrid' => ['label' => 'Hybrid', 'badge' => 'amber'],
            'remote' => ['label' => 'Remote', 'badge' => 'navy'],
        ];
    }

    /**
     * @return array<string, array{label: string, badge: string}>
     */
    protected function vacancyStatuses(): array
    {
        return [
            'open' => ['label' => 'Dibuka', 'badge' => 'teal'],
            'closed' => ['label' => 'Ditutup', 'badge' => 'danger'],
        ];
    }

    /**
     * Pencarian teks sederhana (tidak peka huruf besar/kecil) pada judul, ringkasan, kategori, dan isi.
     *
     * @param  array<int, array<string, mixed>>  $posts
     * @return array<int, array<string, mixed>>
     */
    protected function searchPosts(array $posts, string $keyword): array
    {
        if ($keyword === '') {
            return array_values($posts);
        }

        return array_values(array_filter($posts, function (array $post) use ($keyword): bool {
            $haystack = implode(' ', [
                $post['title'],
                $post['excerpt'],
                $post['category'],
                implode(' ', $post['body']),
            ]);

            return mb_stripos($haystack, $keyword) !== false;
        }));
    }

    /**
     * Paginasi server-side untuk data array sambil mempertahankan query string filter.
     *
     * @param  array<int, mixed>  $items
     */
    protected function paginate(array $items, int $perPage, Request $request): LengthAwarePaginator
    {
        $page = max(1, (int) $request->query('page', 1));
        $total = count($items);

        $slice = array_slice(array_values($items), ($page - 1) * $perPage, $perPage);

        return new LengthAwarePaginator($slice, $total, $perPage, $page, [
            'path' => $request->url(),
            'query' => $request->query(),
        ]);
    }
}
