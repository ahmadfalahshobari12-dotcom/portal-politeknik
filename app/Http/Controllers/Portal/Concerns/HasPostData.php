<?php

namespace App\Http\Controllers\Portal\Concerns;

use Illuminate\Support\Carbon;

trait HasPostData
{
    /**
     * Seluruh publikasi (berita + pengumuman) yang sudah dilengkapi label tampilan.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function posts(): array
    {
        $posts = array_merge($this->beritaPosts(), $this->pengumumanPosts());

        $posts = array_map(function (array $post): array {
            $isNews = $post['type'] === 'berita';

            $post['type_label'] = $isNews ? 'Berita' : 'Pengumuman';
            $post['badge'] = $isNews ? 'teal' : 'amber';
            $post['date_long'] = $this->dateLong($post['date']);
            $post['date_short'] = $this->dateShort($post['date']);
            $carbonDate = Carbon::parse($post['date'])->locale('id');
            $post['day'] = $carbonDate->format('d');
            $post['month'] = strtoupper($carbonDate->translatedFormat('M'));
            $post['url'] = $isNews
                ? route('news.show', $post['slug'])
                : route('announcements.show', $post['slug']);

            return $post;
        }, $posts);

        usort($posts, fn (array $a, array $b): int => strcmp($b['date'], $a['date']));

        return $posts;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function beritaPosts(): array
    {
        return [
            [
                'slug' => 'tim-vokasi-nusantara-raih-juara-1-kontes-mobil-listrik-nasional',
                'type' => 'berita',
                'category' => 'Berita Kampus',
                'title' => 'Tim Vokasi Nusantara Raih Juara 1 Kontes Mobil Listrik Nasional 2026',
                'excerpt' => 'Inovasi efisiensi baterai karya mahasiswa Teknik Otomasi Industri mengungguli 32 perguruan tinggi lain.',
                'date' => '2026-12-18',
                'author' => 'Humas Politeknik Nusantara',
                'image' => 'images/berita_kampus_1.jpg',
                'image_alt' => 'Tim Vokasi Nusantara bersama prototipe mobil listrik di bengkel teknik',
                'body' => [
                    'Tim mahasiswa lintas program studi Politeknik Nusantara berhasil meraih Juara 1 kategori Efisiensi Daya pada ajang Kontes Mobil Listrik Nasional 2026 setelah mengungguli 32 tim dari perguruan tinggi negeri dan swasta se-Indonesia.',
                    'Kendaraan listrik prototipe bernama "Nusantara EV-04" ini dirancang selama enam bulan di Laboratorium Otomasi & Robotika dengan mengintegrasikan sistem manajemen baterai cerdas berbasis mikrokontroler dan rangka aluminium ringan hasil fabrikasi bengkel mesin kampus.',
                    'Ketua tim, Rizky Hidayat (mahasiswa D4 Teknik Otomasi Industri), menyampaikan bahwa dukungan fasilitas laboratorium serta bimbingan intensif dari dosen dan praktisi mitra industri menjadi faktor penentu keberhasilan tim dalam menekan konsumsi energi hingga 18% dibanding generasi sebelumnya.',
                ],
            ],
            [
                'slug' => 'penandatanganan-mou-magang-industri-dengan-18-mitra-baru',
                'type' => 'berita',
                'category' => 'Kerja Sama',
                'title' => 'Penandatanganan MoU Magang Industri dengan 18 Mitra Baru',
                'excerpt' => 'Perluasan kuota magang mahasiswa di sektor manufaktur pintar, energi terbarukan, dan perbankan.',
                'date' => '2026-12-11',
                'author' => 'Humas Politeknik Nusantara',
                'image' => 'images/berita_kampus_2.jpg',
                'image_alt' => 'Penandatanganan kerja sama magang industri antara pimpinan kampus dan mitra',
                'body' => [
                    'Politeknik Nusantara menandatangani nota kesepahaman (MoU) kerja sama magang industri dengan 18 mitra baru yang bergerak di sektor manufaktur pintar, energi terbarukan, perbankan, dan ekonomi digital.',
                    'Penambahan mitra ini memperluas kapasitas penempatan magang bersertifikat konversi 20 SKS bagi mahasiswa jenjang D3 dan D4, sekaligus membuka peluang riset terapan bersama dosen program studi.',
                    'Direktur Politeknik Nusantara menyampaikan bahwa setiap kerja sama akan dilengkapi kurikulum pelatihan bersama, penunjukan mentor industri, serta evaluasi capaian pembelajaran yang terukur.',
                ],
            ],
            [
                'slug' => 'kuliah-umum-arsitektur-cloud-bersama-praktisi-telkom',
                'type' => 'berita',
                'category' => 'Akademik',
                'title' => 'Kuliah Umum Arsitektur Cloud Bersama Praktisi Telkom',
                'excerpt' => 'Lebih dari 200 mahasiswa D4 TRPL mengikuti lokakarya langsung pengelolaan infrastruktur cloud.',
                'date' => '2026-12-04',
                'author' => 'Humas Politeknik Nusantara',
                'image' => 'images/hero_vokasi_2.jpg',
                'image_alt' => 'Mahasiswa mengikuti sesi praktik komputasi awan',
                'body' => [
                    'Lebih dari 200 mahasiswa D4 Teknologi Rekayasa Perangkat Lunak mengikuti kuliah umum bertema arsitektur komputasi awan bersama praktisi dari PT Telkom Indonesia Tbk.',
                    'Dalam sesi lokakarya, mahasiswa mempraktikkan perancangan layanan terdistribusi, pengelolaan kontainer, serta penerapan prinsip keandalan dan keamanan sistem di lingkungan cloud.',
                    'Kegiatan ini merupakan bagian dari penyelarasan kurikulum antara kampus dan mitra industri agar materi perkuliahan selalu mengikuti kebutuhan teknis dunia kerja terkini.',
                ],
            ],
            [
                'slug' => 'laboratorium-otomasi-robotika-resmikan-lini-produksi-mini-berbasis-iot',
                'type' => 'berita',
                'category' => 'Fasilitas',
                'title' => 'Laboratorium Otomasi & Robotika Resmikan Lini Produksi Mini Berbasis IoT',
                'excerpt' => 'Fasilitas praktik baru menghubungkan lengan robotik, PLC, dan dasbor IoT untuk proyek capstone mahasiswa.',
                'date' => '2026-11-20',
                'author' => 'Humas Politeknik Nusantara',
                'image' => 'images/hero_vokasi_1.jpg',
                'image_alt' => 'Mahasiswa Politeknik Nusantara mengoperasikan lengan robotik industri di laboratorium',
                'body' => [
                    'Laboratorium Otomasi & Robotika Politeknik Nusantara meresmikan lini produksi mini berbasis Internet of Things (IoT) yang menghubungkan lengan robotik, trainer PLC, dan dasbor pemantauan terpusat.',
                    'Fasilitas ini digunakan mahasiswa D4 Teknik Otomasi Industri untuk proyek capstone, mulai dari perancangan alur produksi, pemrograman kendali, hingga analisis efisiensi menggunakan data sensor waktu nyata.',
                    'Ke depan, lini produksi mini akan dimanfaatkan sebagai sarana pelatihan bersama mitra industri dan ajang seleksi tim yang mewakili kampus pada kompetisi otomasi tingkat nasional.',
                ],
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function pengumumanPosts(): array
    {
        return [
            [
                'slug' => 'pembukaan-pendaftaran-magang-industri-semester-genap-2026-2027',
                'type' => 'pengumuman',
                'category' => 'Akademik',
                'title' => 'Pembukaan Pendaftaran Magang Industri Semester Genap 2026/2027',
                'excerpt' => 'Unggah berkas CV dan transkrip melalui Portal Karir paling lambat 15 Januari 2027.',
                'date' => '2026-12-24',
                'author' => 'Wakil Direktur Bidang Akademik',
                'image' => null,
                'image_alt' => null,
                'body' => [
                    'Pendaftaran magang industri bersertifikat untuk Semester Genap 2026/2027 resmi dibuka mulai 24 Desember 2026 hingga 15 Januari 2027 melalui Portal Karir kampus.',
                    'Mahasiswa wajib mengunggah CV terbaru, transkrip nilai sementara, dan surat rekomendasi Ketua Program Studi. Pastikan seluruh dokumen terbaca jelas dan sesuai dengan posisi yang dilamar.',
                    'Penempatan mengikuti kuota serta kebutuhan mitra industri. Seluruh pelamar dijadwalkan mengikuti sesi pembekalan pada 20 Januari 2027 sebelum proses seleksi oleh perusahaan dimulai.',
                ],
            ],
            [
                'slug' => 'jadwal-ujian-sertifikasi-kompetensi-bnsp-gelombang-i',
                'type' => 'pengumuman',
                'category' => 'Akademik',
                'title' => 'Jadwal Ujian Sertifikasi Kompetensi BNSP Gelombang I',
                'excerpt' => 'Berlaku bagi seluruh mahasiswa tingkat akhir Program Studi D3 dan D4 di lingkungan kampus.',
                'date' => '2026-12-19',
                'author' => 'Bagian Akademik Politeknik Nusantara',
                'image' => null,
                'image_alt' => null,
                'body' => [
                    'Ujian sertifikasi kompetensi BNSP Gelombang I akan dilaksanakan pada 9 hingga 14 Februari 2027 di laboratorium masing-masing program studi.',
                    'Peserta yang eligible adalah mahasiswa tingkat akhir Program Studi D3 dan D4 yang telah menyelesaikan seluruh mata kuliah praktik inti serta mendaftar melalui dosen koordinator sertifikasi.',
                    'Kartu ujian dan jadwal rinci per skema akan dibagikan paling lambat 2 Februari 2027 melalui akun SIAKAD masing-masing mahasiswa.',
                ],
            ],
            [
                'slug' => 'pengisian-krs-online-dan-konsultasi-dosen-wali',
                'type' => 'pengumuman',
                'category' => 'Akademik',
                'title' => 'Pengisian KRS Online & Konsultasi Dosen Wali',
                'excerpt' => 'Akses sistem SIAKAD mulai 2 Januari 2027 sesuai jadwal masing-masing jurusan.',
                'date' => '2026-12-12',
                'author' => 'Bagian Akademik Politeknik Nusantara',
                'image' => null,
                'image_alt' => null,
                'body' => [
                    'Pengisian Kartu Rencana Studi (KRS) Semester Genap 2026/2027 dibuka pada 2 Januari 2027 pukul 08.00 WIB melalui sistem SIAKAD.',
                    'Jadwal pengisian diatur bergiliran per jurusan. Mahasiswa diimbau mengikuti jadwal masing-masing dan berkonsultasi dengan dosen wali sebelum menekan tombol simpan KRS.',
                    'Batas akhir pengisian KRS adalah 9 Januari 2027 pukul 23.59 WIB. Keterlambatan pengisian dapat memengaruhi status registrasi semester.',
                ],
            ],
            [
                'slug' => 'seleksi-beasiswa-prestasi-vokasi-dan-kip-kuliah-2027',
                'type' => 'pengumuman',
                'category' => 'Beasiswa',
                'title' => 'Seleksi Beasiswa Prestasi Vokasi & KIP Kuliah 2027',
                'excerpt' => 'Pendaftaran jalur prestasi dibuka bagi calon mahasiswa baru berprestasi.',
                'date' => '2026-12-05',
                'author' => 'Bagian Kemahasiswaan Politeknik Nusantara',
                'image' => null,
                'image_alt' => null,
                'body' => [
                    'Seleksi Beasiswa Prestasi Vokasi dan KIP Kuliah untuk tahun akademik 2027/2028 dibuka mulai 5 Desember 2026 hingga 28 Februari 2027.',
                    'Beasiswa Prestasi Vokasi ditujukan bagi calon mahasiswa baru dengan capaian akademik atau prestasi non-akademik tingkat nasional, sedangkan KIP Kuliah diperuntukkan bagi mahasiswa dari keluarga kurang mampu secara ekonomi.',
                    'Informasi lengkap mengenai persyaratan, dokumen pendukung, dan alur pendaftaran dapat dilihat pada laman Penerimaan Mahasiswa Baru atau ditanyakan langsung ke kantor Bagian Kemahasiswaan.',
                ],
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function postsByType(string $type): array
    {
        return array_values(array_filter($this->posts(), fn (array $post): bool => $post['type'] === $type));
    }

    /**
     * @return array<string, mixed>|null
     */
    protected function findPost(string $type, string $slug): ?array
    {
        foreach ($this->posts() as $post) {
            if ($post['type'] === $type && $post['slug'] === $slug) {
                return $post;
            }
        }

        return null;
    }
}
