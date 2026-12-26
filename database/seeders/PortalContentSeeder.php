<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class PortalContentSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $editor = User::where('role', User::ROLE_EDITOR)->first() ?? $admin;

        $this->seedPages();
        $this->seedPosts($admin, $editor);
        $this->seedStudyPrograms();
        $this->seedFacilities();
        $this->seedHeroSlides();
        $this->seedTestimonials();
        $this->seedSiteLinks();
    }

    private function seedPages(): void
    {
        $pages = [
            [
                'title' => 'Sambutan Direktur',
                'slug' => 'sambutan-direktur',
                'meta_description' => 'Sambutan Direktur Politeknik Nusantara untuk civitas akademika dan mitra industri.',
                'body' => "Selamat datang di Portal Resmi Politeknik Nusantara.\n\nPoliteknik Nusantara berkomitmen menghadirkan pendidikan vokasi yang relevan dengan kebutuhan industri. Melalui kolaborasi bersama mitra industri, mahasiswa memperoleh pengalaman belajar berbasis proyek nyata dan kesempatan magang yang terarah.\n\nKami mengucapkan terima kasih kepada seluruh dosen, tenaga kependidikan, mahasiswa, alumni, dan mitra yang terus mendukung pengembangan kampus.",
            ],
            [
                'title' => 'Visi dan Misi',
                'slug' => 'visi-misi',
                'meta_description' => 'Visi dan misi Politeknik Nusantara sebagai perguruan tinggi vokasi unggul.',
                'body' => "VISI\nMenjadi perguruan tinggi vokasi yang unggul, adaptif, dan berdaya saing global pada tahun 2035.\n\nMISI\n1. Menyelenggarakan pendidikan vokasi yang berbasis kompetensi dan kebutuhan industri.\n2. Mengembangkan penelitian terapan yang bermanfaat bagi masyarakat dan dunia usaha.\n3. Memperkuat kemitraan strategis dengan industri dalam dan luar negeri.\n4. Membangun karakter mahasiswa yang profesional, berintegritas, dan berjiwa wirausaha.",
            ],
            [
                'title' => 'Sejarah Singkat',
                'slug' => 'sejarah-singkat',
                'meta_description' => 'Sejarah berdirinya Politeknik Nusantara.',
                'body' => "Politeknik Nusantara didirikan pada tahun 2009 sebagai jawaban atas kebutuhan tenaga kerja terampil di bidang teknologi, bisnis, dan rekayasa.\n\nSejak awal berdiri, kampus mengedepankan pembelajaran praktik dengan porsi besar di laboratorium dan bengkel. Pada tahun 2018, Politeknik Nusantara memperluas jaringan kemitraan industri dan membuka program sarjana terapan.\n\nHingga kini, lebih dari sepuluh ribu alumni telah berkontribusi di berbagai sektor industri di Indonesia.",
            ],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(
                ['slug' => $page['slug']],
                $page + ['is_published' => true]
            );
        }
    }

    private function seedPosts(User $admin, User $editor): void
    {
        $posts = [
            [
                'user_id' => $admin->id,
                'title' => 'Politeknik Nusantara Resmikan Laboratorium Keamanan Siber',
                'slug' => 'politeknik-nusantara-resmikan-laboratorium-keamanan-siber',
                'type' => Post::TYPE_BERITA,
                'excerpt' => 'Laboratorium baru dilengkapi perangkat jaringan dan server untuk mendukung pembelajaran keamanan siber.',
                'body' => "Politeknik Nusantara meresmikan Laboratorium Keamanan Siber pada Kamis (10/12). Fasilitas ini dilengkapi perangkat jaringan, server virtualisasi, dan workstation untuk praktikum mahasiswa.\n\nDirektur Politeknik Nusantara menyampaikan bahwa laboratorium tersebut akan digunakan untuk mata kuliah jaringan, keamanan informasi, serta proyek kolaborasi bersama mitra industri.\n\nSelain untuk perkuliahan, laboratorium juga dibuka untuk kegiatan sertifikasi kompetensi dan pelatihan masyarakat.",
                'is_published' => true,
                'published_at' => Carbon::parse('2026-12-10 08:00:00'),
            ],
            [
                'user_id' => $editor->id,
                'title' => 'Tim Mahasiswa Raih Juara 2 Kompetisi Inovasi Aplikasi Vokasi',
                'slug' => 'tim-mahasiswa-raih-juara-2-kompetisi-inovasi-aplikasi-vokasi',
                'type' => Post::TYPE_BERITA,
                'excerpt' => 'Aplikasi pemantauan kualitas air berbasis IoT karya mahasiswa Teknik Informatika meraih penghargaan nasional.',
                'body' => "Tim mahasiswa Politeknik Nusantara berhasil meraih juara 2 pada Kompetisi Inovasi Aplikasi Vokasi tingkat nasional yang digelar di Bandung.\n\nTim mengembangkan aplikasi pemantauan kualitas air berbasis Internet of Things yang dapat mengirimkan data secara berkala ke dashboard pengguna.\n\nCapaian ini merupakan hasil kerja sama lintas program studi antara Teknik Informatika dan Teknik Elektronika.",
                'is_published' => true,
                'published_at' => Carbon::parse('2026-12-05 09:30:00'),
            ],
            [
                'user_id' => $editor->id,
                'title' => 'Politeknik Nusantara Gelar Job Fair dan Expo Magang 2027',
                'slug' => 'job-fair-dan-expo-magang-2027',
                'type' => Post::TYPE_BERITA,
                'excerpt' => 'Lebih dari 30 mitra industri hadir dalam job fair dan expo magang di kampus.',
                'body' => "Politeknik Nusantara akan menggelar Job Fair dan Expo Magang 2027 pada 20-21 Januari 2027 di Aula Serbaguna Kampus.\n\nAcara ini menghadirkan lebih dari 30 perusahaan mitra dari sektor teknologi, perbankan, manufaktur, logistik, dan ekonomi kreatif.\n\nMahasiswa tingkat akhir dan alumni dapat melakukan wawancara langsung dengan perwakilan perusahaan. Informasi lowongan magang terbaru dapat dilihat melalui halaman Magang di portal ini.",
                'is_published' => true,
                'published_at' => Carbon::parse('2026-12-18 10:00:00'),
            ],
            [
                'user_id' => $admin->id,
                'title' => 'Pembukaan Pendaftaran Magang Semester Genap 2026/2027',
                'slug' => 'pendaftaran-magang-semester-genap-2026-2027',
                'type' => Post::TYPE_BERITA,
                'excerpt' => 'Pendaftaran magang untuk mahasiswa semester 5 dan 6 dibuka hingga 15 Januari 2027.',
                'body' => "Program Studi di Politeknik Nusantara membuka pendaftaran magang industri untuk semester genap tahun akademik 2026/2027.\n\nPendaftaran dibuka hingga 15 Januari 2027 melalui portal magang dan dikoordinasikan oleh koordinator magang masing-masing program studi.\n\nMahasiswa diimbau melengkapi dokumen seperti KTM, transkrip nilai sementara, dan surat pengantar dari program studi.",
                'is_published' => true,
                'published_at' => Carbon::parse('2026-12-22 08:00:00'),
            ],
            [
                'user_id' => $editor->id,
                'title' => 'Draf Berita Kegiatan Bakti Sosial Mahasiswa',
                'slug' => 'draf-berita-kegiatan-bakti-sosial-mahasiswa',
                'type' => Post::TYPE_BERITA,
                'excerpt' => 'Draf berita yang masih dalam tahap penyuntingan redaksi.',
                'body' => "Kegiatan bakti sosial mahasiswa Politeknik Nusantara dilaksanakan di desa mitra kampus.\n\nArtikel ini masih berstatus draf dan belum dipublikasikan ke halaman publik.",
                'is_published' => false,
                'published_at' => null,
            ],
            [
                'user_id' => $editor->id,
                'title' => 'Jadwal Ujian Akhir Semester Ganjil 2026/2027',
                'slug' => 'jadwal-ujian-akhir-semester-ganjil-2026-2027',
                'type' => Post::TYPE_PENGUMUMAN,
                'excerpt' => 'Ujian Akhir Semester Ganjil dilaksanakan pada 12-23 Januari 2027.',
                'body' => "Diberitahukan kepada seluruh mahasiswa bahwa Ujian Akhir Semester Ganjil tahun akademik 2026/2027 dilaksanakan pada 12-23 Januari 2027.\n\nMahasiswa wajib membawa Kartu Tanda Mahasiswa dan sudah melunasi administrasi keuangan sebelum ujian dimulai.\n\nJadwal rinci per mata kuliah dapat diakses melalui portal akademik masing-masing program studi.",
                'is_published' => true,
                'published_at' => Carbon::parse('2026-12-20 07:30:00'),
            ],
            [
                'user_id' => $editor->id,
                'title' => 'Libur Nasional dan Cuti Bersama Hari Raya Natal 2026',
                'slug' => 'libur-nasional-dan-cuti-bersama-natal-2026',
                'type' => Post::TYPE_PENGUMUMAN,
                'excerpt' => 'Kegiatan perkuliahan diliburkan pada 25-26 Desember 2026.',
                'body' => "Sehubungan dengan peringatan Hari Raya Natal 2026, kegiatan perkuliahan dan layanan administrasi di Politeknik Nusantara diliburkan pada 25-26 Desember 2026.\n\nKegiatan perkuliahan kembali normal pada Senin, 28 Desember 2026.\n\nLayanan darurat dapat menghubungi sekretariat melalui email resmi kampus.",
                'is_published' => true,
                'published_at' => Carbon::parse('2026-12-19 11:00:00'),
            ],
            [
                'user_id' => $admin->id,
                'title' => 'Pengumuman Hasil Seleksi Program Magang Bersertifikat',
                'slug' => 'pengumuman-hasil-seleksi-program-magang-bersertifikat',
                'type' => Post::TYPE_PENGUMUMAN,
                'excerpt' => 'Daftar peserta lolos seleksi program magang bersertifikat semester genap 2026/2027.',
                'body' => "Berdasarkan hasil seleksi berkas dan wawancara, berikut daftar peserta yang lolos Program Magang Bersertifikat semester genap 2026/2027.\n\nPeserta yang dinyatakan lolos diwajibkan mengikuti pembekalan pada 5 Januari 2027 di Aula Serbaguna.\n\nKeputusan panitia seleksi bersifat final dan tidak dapat diganggu gugat.",
                'is_published' => true,
                'published_at' => Carbon::parse('2026-12-23 13:00:00'),
            ],
        ];

        foreach ($posts as $post) {
            Post::updateOrCreate(
                ['slug' => $post['slug']],
                $post + ['image' => null]
            );
        }
    }

    private function seedStudyPrograms(): void
    {
        $programs = [
            [
                'name' => 'D3 Teknik Informatika',
                'slug' => 'd3-teknik-informatika',
                'degree' => 'D3',
                'description' => 'Program studi yang membekali mahasiswa dengan kompetensi pemrograman, basis data, jaringan komputer, dan pengembangan aplikasi web maupun mobile.',
                'duration' => '6 Semester',
                'accreditation' => 'A',
                'sort_order' => 1,
            ],
            [
                'name' => 'D4 Teknologi Rekayasa Perangkat Lunak',
                'slug' => 'd4-teknologi-rekayasa-perangkat-lunak',
                'degree' => 'D4',
                'description' => 'Program sarjana terapan yang berfokus pada rekayasa perangkat lunak, arsitektur sistem, pengujian, dan manajemen proyek TI.',
                'duration' => '8 Semester',
                'accreditation' => 'Baik Sekali',
                'sort_order' => 2,
            ],
            [
                'name' => 'D3 Akuntansi',
                'slug' => 'd3-akuntansi',
                'degree' => 'D3',
                'description' => 'Program studi yang menyiapkan tenaga profesional di bidang akuntansi keuangan, akuntansi biaya, perpajakan, dan audit.',
                'duration' => '6 Semester',
                'accreditation' => 'A',
                'sort_order' => 3,
            ],
            [
                'name' => 'D4 Manajemen Bisnis Internasional',
                'slug' => 'd4-manajemen-bisnis-internasional',
                'degree' => 'D4',
                'description' => 'Program sarjana terapan yang mempersiapkan lulusan untuk mengelola bisnis lintas negara, pemasaran digital, dan rantai pasok global.',
                'duration' => '8 Semester',
                'accreditation' => 'Baik Sekali',
                'sort_order' => 4,
            ],
            [
                'name' => 'D3 Teknik Mesin',
                'slug' => 'd3-teknik-mesin',
                'degree' => 'D3',
                'description' => 'Program studi yang menekankan praktik manufaktur, CAD/CAM, perawatan mesin, dan pengendalian mutu produk.',
                'duration' => '6 Semester',
                'accreditation' => 'B',
                'sort_order' => 5,
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::updateOrCreate(
                ['slug' => $program['slug']],
                $program + ['image' => null, 'is_active' => true]
            );
        }
    }

    private function seedFacilities(): void
    {
        $facilities = [
            ['name' => 'Perpustakaan Terpadu', 'slug' => 'perpustakaan-terpadu', 'description' => 'Koleksi buku vokasi, jurnal nasional, dan ruang baca digital dengan akses katalog daring.', 'sort_order' => 1],
            ['name' => 'Laboratorium Komputer', 'slug' => 'laboratorium-komputer', 'description' => 'Tersedia enam ruang laboratorium komputer dengan perangkat terkini untuk praktikum pemrograman dan desain.', 'sort_order' => 2],
            ['name' => 'Laboratorium Jaringan dan Keamanan Siber', 'slug' => 'laboratorium-jaringan-dan-keamanan-siber', 'description' => 'Dilengkapi router, switch manageable, server virtualisasi, dan perangkat keamanan jaringan.', 'sort_order' => 3],
            ['name' => 'Bengkel Praktik Manufaktur', 'slug' => 'bengkel-praktik-manufaktur', 'description' => 'Bengkel mesin bubut, frais, welding, dan area kerja CAD/CAM untuk praktik mahasiswa teknik mesin.', 'sort_order' => 4],
            ['name' => 'Aula Serbaguna', 'slug' => 'aula-serbaguna', 'description' => 'Aula berkapasitas 500 orang untuk seminar, wisuda, job fair, dan kegiatan kemahasiswaan.', 'sort_order' => 5],
            ['name' => 'Klinik Kampus', 'slug' => 'klinik-kampus', 'description' => 'Layanan kesehatan dasar bagi mahasiswa dan civitas akademika pada hari kerja.', 'sort_order' => 6],
        ];

        foreach ($facilities as $facility) {
            Facility::updateOrCreate(
                ['slug' => $facility['slug']],
                $facility + ['image' => null, 'is_active' => true]
            );
        }
    }

    private function seedHeroSlides(): void
    {
        $slides = [
            [
                'title' => 'Pendidikan Vokasi yang Terhubung dengan Industri',
                'subtitle' => 'Belajar langsung dari praktisi dan mitra industri melalui proyek nyata serta program magang terstruktur.',
                'link_url' => '/profil',
                'button_text' => 'Profil Kampus',
                'sort_order' => 1,
            ],
            [
                'title' => 'Program Studi Unggulan Berbasis Kompetensi',
                'subtitle' => 'Pilih program studi D3 dan D4 yang dirancang sesuai kebutuhan dunia kerja masa kini.',
                'link_url' => '/program-studi',
                'button_text' => 'Lihat Program Studi',
                'sort_order' => 2,
            ],
            [
                'title' => 'Karier Terbangun Bersama Mitra Industri',
                'subtitle' => 'Temukan lowongan magang terbaru dari mitra industri terpercaya Politeknik Nusantara.',
                'link_url' => '/magang',
                'button_text' => 'Cari Lowongan Magang',
                'sort_order' => 3,
            ],
        ];

        foreach ($slides as $slide) {
            HeroSlide::updateOrCreate(
                ['title' => $slide['title']],
                $slide + ['image' => null, 'is_active' => true]
            );
        }
    }

    private function seedTestimonials(): void
    {
        $testimonials = [
            [
                'name' => 'Rina Kartika',
                'role' => 'Software Engineer',
                'company' => 'PT Nusantara Teknologi Digital',
                'quote' => 'Pengalaman magang di Politeknik Nusantara membuat saya terbiasa bekerja dalam tim agile dan memahami alur pengembangan produk secara nyata.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Dimas Prasetyo',
                'role' => 'Supervisor Operasional',
                'company' => 'PT Logistik Nusantara Sejahtera',
                'quote' => 'Lulusan Politeknik Nusantara siap kerja, disiplin, dan mampu beradaptasi cepat dengan standar operasional perusahaan.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Siti Aisyah',
                'role' => 'Mahasiswa D3 Akuntansi',
                'company' => null,
                'quote' => 'Dosen sangat suportif dan laboratorium akuntansi membantu saya memahami siklus akuntansi secara praktis.',
                'sort_order' => 3,
            ],
            [
                'name' => 'Andi Wijaya',
                'role' => 'Talent Acquisition Manager',
                'company' => 'PT Bank Nusantara Mandiri',
                'quote' => 'Kemitraan dengan Politeknik Nusantara menghasilkan kandidat magang yang memiliki dasar teknis kuat dan etika kerja yang baik.',
                'sort_order' => 4,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::updateOrCreate(
                ['name' => $testimonial['name']],
                $testimonial + ['photo' => null, 'is_active' => true]
            );
        }
    }

    private function seedSiteLinks(): void
    {
        $links = [
            ['label' => 'SIAKAD', 'url' => 'https://siakad.politekniknusantara.ac.id', 'category' => SiteLink::CATEGORY_SISTEM_INFORMASI, 'sort_order' => 1],
            ['label' => 'E-Learning', 'url' => 'https://elearning.politekniknusantara.ac.id', 'category' => SiteLink::CATEGORY_SISTEM_INFORMASI, 'sort_order' => 2],
            ['label' => 'Perpustakaan Digital', 'url' => 'https://perpustakaan.politekniknusantara.ac.id', 'category' => SiteLink::CATEGORY_SISTEM_INFORMASI, 'sort_order' => 3],
            ['label' => 'PMB Online', 'url' => 'https://pmb.politekniknusantara.ac.id', 'category' => SiteLink::CATEGORY_SISTEM_INFORMASI, 'sort_order' => 4],
            ['label' => 'Alamat Kampus', 'url' => null, 'category' => SiteLink::CATEGORY_KONTAK, 'sort_order' => 5],
            ['label' => 'Telepon Kampus', 'url' => 'tel:+622112345678', 'category' => SiteLink::CATEGORY_KONTAK, 'sort_order' => 6],
            ['label' => 'Email Resmi', 'url' => 'mailto:info@politekniknusantara.ac.id', 'category' => SiteLink::CATEGORY_KONTAK, 'sort_order' => 7],
            ['label' => 'Instagram', 'url' => 'https://instagram.com/politekniknusantara', 'category' => SiteLink::CATEGORY_SOSIAL, 'sort_order' => 8],
            ['label' => 'YouTube', 'url' => 'https://youtube.com/@politekniknusantara', 'category' => SiteLink::CATEGORY_SOSIAL, 'sort_order' => 9],
        ];

        foreach ($links as $link) {
            SiteLink::updateOrCreate(
                ['label' => $link['label']],
                $link + ['is_active' => true]
            );
        }
    }
}
