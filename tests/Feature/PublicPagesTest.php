<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\Internship;
use App\Models\Page;
use App\Models\Partner;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\User;
use Database\Seeders\PartnerInternshipSeeder;
use Database\Seeders\PortalContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $editor;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create(['name' => 'Admin Redaksi']);
        $this->editor = User::factory()->editor()->create(['name' => 'Editor Redaksi']);

        $this->seed(PortalContentSeeder::class);
        $this->seed(PartnerInternshipSeeder::class);
    }

    public function test_all_public_index_pages_return_200(): void
    {
        $routes = [
            '/',
            '/profil',
            '/program-studi',
            '/fasilitas',
            '/berita',
            '/pengumuman',
            '/mitra',
            '/magang',
        ];

        foreach ($routes as $route) {
            $this->get($route)->assertOk();
        }
    }

    public function test_home_page_shows_database_content_only(): void
    {
        $inactiveProgram = StudyProgram::factory()->inactive()->create(['name' => 'Prodi Nonaktif Rahasia']);
        $inactiveFacility = Facility::factory()->inactive()->create(['name' => 'Fasilitas Nonaktif Rahasia']);
        $inactiveSlide = \App\Models\HeroSlide::factory()->inactive()->create(['title' => 'Slide Nonaktif Rahasia']);
        $inactiveTestimonial = \App\Models\Testimonial::factory()->inactive()->create(['name' => 'Testimoni Nonaktif Rahasia']);
        $inactivePartner = Partner::factory()->inactive()->create(['name' => 'Mitra Nonaktif Rahasia']);
        $draftPost = Post::factory()->berita()->draft()->create(['title' => 'Berita Draf Rahasia']);
        $inactiveLink = SiteLink::factory()->inactive()->create(['label' => 'Tautan Nonaktif Rahasia']);
        $activeLink = SiteLink::factory()->create(['label' => 'Tautan Aktif Rahasia']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Pendidikan Vokasi yang Terhubung dengan Industri')
            ->assertSee('Program Studi Unggulan')
            ->assertSee('Mitra Industri Unggulan')
            ->assertSee('Lowongan Magang Terbaru')
            ->assertSee('Testimoni Mahasiswa &amp; Alumni', false)
            ->assertSee('Fasilitas Kampus')
            ->assertSee('Sambutan Direktur')
            ->assertSee('D4 Teknologi Rekayasa Perangkat Lunak')
            ->assertSee('PT Nusantara Teknologi Digital')
            ->assertSee('Software QA Intern')
            ->assertSee('Rina Kartika')
            ->assertSee('Perpustakaan Terpadu')
            ->assertSee('SIAKAD')
            ->assertSee('Tautan Aktif Rahasia')
            ->assertDontSee($inactiveProgram->name)
            ->assertDontSee($inactiveFacility->name)
            ->assertDontSee($inactiveSlide->title)
            ->assertDontSee($inactiveTestimonial->name)
            ->assertDontSee($inactivePartner->name)
            ->assertDontSee($draftPost->title)
            ->assertDontSee($inactiveLink->label)
            ->assertDontSee('PT Manufaktur Presisi Nusantara')
            ->assertDontSee('Draf Berita Kegiatan Bakti Sosial Mahasiswa');
    }

    public function test_profile_page_shows_published_pages(): void
    {
        $draft = Page::factory()->draft()->create(['title' => 'Halaman Draf Rahasia']);

        $this->get('/profil')
            ->assertOk()
            ->assertSeeInOrder(['Sambutan Direktur', 'Visi dan Misi', 'Sejarah Singkat'])
            ->assertSee('Selamat datang di Portal Resmi Politeknik Nusantara.')
            ->assertSee('Menjadi perguruan tinggi vokasi yang unggul')
            ->assertDontSee($draft->title);
    }

    public function test_study_programs_show_only_active_records_and_support_jenjang_filter(): void
    {
        $inactive = StudyProgram::factory()->inactive()->create([
            'name' => 'Prodi Nonaktif Rahasia',
            'slug' => 'prodi-nonaktif-rahasia',
        ]);

        $this->get('/program-studi')
            ->assertOk()
            ->assertSee('D3 Teknik Informatika')
            ->assertSee('D4 Teknologi Rekayasa Perangkat Lunak')
            ->assertSee('D4 Manajemen Bisnis Internasional')
            ->assertDontSee($inactive->name);

        $this->get('/program-studi?jenjang=D4')
            ->assertOk()
            ->assertSee('Teknologi Rekayasa Perangkat Lunak')
            ->assertSee('Manajemen Bisnis Internasional')
            ->assertDontSee('D3 Teknik Informatika')
            ->assertDontSee('D3 Akuntansi');

        $this->get('/program-studi?jenjang=D3')
            ->assertOk()
            ->assertSee('D3 Teknik Informatika')
            ->assertSee('D3 Akuntansi')
            ->assertDontSee('D4 Teknologi Rekayasa Perangkat Lunak');

        // Nilai jenjang di luar daftar diabaikan (tampilkan semua).
        $this->get('/program-studi?jenjang=S1')
            ->assertOk()
            ->assertSee('D3 Teknik Informatika')
            ->assertSee('D4 Teknologi Rekayasa Perangkat Lunak');
    }

    public function test_study_program_detail_shows_active_program_and_hides_inactive(): void
    {
        $inactive = StudyProgram::factory()->inactive()->create(['slug' => 'prodi-nonaktif-rahasia']);

        $this->get('/program-studi/d3-teknik-informatika')
            ->assertOk()
            ->assertSee('D3 Teknik Informatika')
            ->assertSee('D3 Ahli Madya')
            ->assertSee('6 Semester')
            ->assertSee('pemrograman, basis data, jaringan komputer')
            ->assertSee('Perpustakaan Terpadu');

        $this->get('/program-studi/'.$inactive->slug)->assertNotFound();
        $this->get('/program-studi/program-tidak-ada')->assertNotFound();
    }

    public function test_facility_pages_show_only_active_records(): void
    {
        $inactive = Facility::factory()->inactive()->create([
            'name' => 'Fasilitas Nonaktif Rahasia',
            'slug' => 'fasilitas-nonaktif-rahasia',
        ]);

        $this->get('/fasilitas')
            ->assertOk()
            ->assertSee('Perpustakaan Terpadu')
            ->assertSee('Laboratorium Komputer')
            ->assertSee('Klinik Kampus')
            ->assertDontSee($inactive->name);

        $this->get('/fasilitas/laboratorium-komputer')
            ->assertOk()
            ->assertSee('Laboratorium Komputer')
            ->assertSee('Tersedia enam ruang laboratorium komputer')
            ->assertSee('Fasilitas Lainnya')
            ->assertSee('Perpustakaan Terpadu');

        $this->get('/fasilitas/'.$inactive->slug)->assertNotFound();
        $this->get('/fasilitas/fasilitas-tidak-ada')->assertNotFound();
    }

    public function test_news_pages_search_only_published_news(): void
    {
        $future = Post::factory()->berita()->create([
            'title' => 'Berita Terjadwal Masa Depan',
            'published_at' => now()->addDay(),
        ]);

        $this->get('/berita')
            ->assertOk()
            ->assertSee('Politeknik Nusantara Resmikan Laboratorium Keamanan Siber')
            ->assertSee('Politeknik Nusantara Gelar Job Fair dan Expo Magang 2027')
            ->assertSee('Pembukaan Pendaftaran Magang Semester Genap 2026/2027')
            ->assertDontSee('Draf Berita Kegiatan Bakti Sosial Mahasiswa')
            ->assertDontSee('Jadwal Ujian Akhir Semester Ganjil 2026/2027')
            ->assertDontSee($future->title);

        $this->get('/berita?q=job+fair')
            ->assertOk()
            ->assertSee('Politeknik Nusantara Gelar Job Fair dan Expo Magang 2027')
            ->assertSee('1 berita ditemukan')
            ->assertDontSee('Politeknik Nusantara Resmikan Laboratorium Keamanan Siber');

        $this->get('/berita?q=tidak-akan-ketemu')
            ->assertOk()
            ->assertSee('Berita Tidak Ditemukan');

        $this->get('/berita/politeknik-nusantara-resmikan-laboratorium-keamanan-siber')
            ->assertOk()
            ->assertSee('Politeknik Nusantara Resmikan Laboratorium Keamanan Siber')
            ->assertSee('Fasilitas ini dilengkapi perangkat jaringan, server virtualisasi, dan workstation untuk praktikum mahasiswa.')
            ->assertSee('Admin Redaksi');

        $this->get('/berita/draf-berita-kegiatan-bakti-sosial-mahasiswa')->assertNotFound();
        $this->get('/berita/'.$future->slug)->assertNotFound();
        $this->get('/berita/tidak-ada')->assertNotFound();
    }

    public function test_news_index_paginates_database_records(): void
    {
        foreach ([1, 2, 3] as $minutes) {
            Post::factory()->berita()->create([
                'title' => 'Berita Tambahan Halaman Satu '.$minutes,
                'published_at' => now()->subMinutes($minutes),
            ]);
        }

        $this->get('/berita')
            ->assertOk()
            ->assertSee('Berita Tambahan Halaman Satu 1')
            ->assertDontSee('Tim Mahasiswa Raih Juara 2 Kompetisi Inovasi Aplikasi Vokasi');

        $this->get('/berita?page=2')
            ->assertOk()
            ->assertSee('Tim Mahasiswa Raih Juara 2 Kompetisi Inovasi Aplikasi Vokasi')
            ->assertSee('Menampilkan', false);
    }

    public function test_announcement_pages_search_only_published_announcements(): void
    {
        $draft = Post::factory()->pengumuman()->draft()->create([
            'title' => 'Pengumuman Draf Rahasia',
            'published_at' => null,
        ]);

        $this->get('/pengumuman')
            ->assertOk()
            ->assertSee('Jadwal Ujian Akhir Semester Ganjil 2026/2027')
            ->assertSee('Libur Nasional dan Cuti Bersama Hari Raya Natal 2026')
            ->assertSee('Pengumuman Hasil Seleksi Program Magang Bersertifikat')
            ->assertDontSee('Politeknik Nusantara Resmikan Laboratorium Keamanan Siber')
            ->assertDontSee($draft->title);

        $this->get('/pengumuman?q=ujian')
            ->assertOk()
            ->assertSee('Jadwal Ujian Akhir Semester Ganjil 2026/2027')
            ->assertSee('1 pengumuman ditemukan')
            ->assertDontSee('Pengumuman Hasil Seleksi Program Magang Bersertifikat');

        $this->get('/pengumuman?q=KRS')
            ->assertOk()
            ->assertSee('Pengumuman Tidak Ditemukan');

        $this->get('/pengumuman/jadwal-ujian-akhir-semester-ganjil-2026-2027')
            ->assertOk()
            ->assertSee('Jadwal Ujian Akhir Semester Ganjil 2026/2027')
            ->assertSee('12-23 Januari 2027')
            ->assertSee('Editor Redaksi');

        $this->get('/pengumuman/'.$draft->slug)->assertNotFound();
        $this->get('/pengumuman/tidak-ada')->assertNotFound();
    }

    public function test_partners_show_only_active_records_and_support_filters(): void
    {
        $inactive = Partner::factory()->inactive()->create([
            'name' => 'Mitra Nonaktif Rahasia',
            'slug' => 'mitra-nonaktif-rahasia',
        ]);

        $this->get('/mitra')
            ->assertOk()
            ->assertSee('PT Nusantara Teknologi Digital')
            ->assertSee('PT Bank Nusantara Mandiri')
            ->assertSee('CV Kreasi Digital Nusantara')
            ->assertSee('5 dari 5 Mitra Ditampilkan')
            ->assertDontSee('PT Manufaktur Presisi Nusantara')
            ->assertDontSee($inactive->name);

        $this->get('/mitra?sektor=Perbankan')
            ->assertOk()
            ->assertSee('PT Bank Nusantara Mandiri')
            ->assertDontSee('PT Nusantara Teknologi Digital');

        $this->get('/mitra?kerja_sama=MoU')
            ->assertOk()
            ->assertSee('PT Bank Nusantara Mandiri')
            ->assertSee('PT Energi Surya Nusantara')
            ->assertDontSee('PT Nusantara Teknologi Digital');

        $this->get('/mitra?q=Logistik')
            ->assertOk()
            ->assertSee('PT Logistik Nusantara Sejahtera')
            ->assertDontSee('PT Bank Nusantara Mandiri');

        $this->get('/mitra?q=tidak-akan-ketemu')
            ->assertOk()
            ->assertSee('Mitra Industri Tidak Ditemukan');

        $this->get('/mitra/pt-manufaktur-presisi-nusantara')->assertNotFound();
        $this->get('/mitra/'.$inactive->slug)->assertNotFound();
        $this->get('/mitra/mitra-tidak-ada')->assertNotFound();
    }

    public function test_partner_detail_shows_active_vacancies_and_contact_information(): void
    {
        $this->get('/mitra/pt-nusantara-teknologi-digital')
            ->assertOk()
            ->assertSee('PT Nusantara Teknologi Digital')
            ->assertSee('https://nusantaradigital.co.id')
            ->assertSee('partnership@nusantaradigital.co.id')
            ->assertSee('3 Lowongan Aktif')
            ->assertSee('3 Posisi Aktif Tersedia')
            ->assertSee('Web Developer Intern')
            ->assertSee('UI/UX Design Intern')
            ->assertSee('Software QA Intern')
            ->assertDontSee('Supply Chain Admin Intern');

        // Mitra dengan lowongan yang sudah ditutup menghitung 0 lowongan aktif.
        $this->get('/mitra/pt-logistik-nusantara-sejahtera')
            ->assertOk()
            ->assertSee('PT Logistik Nusantara Sejahtera')
            ->assertSee('0 Lowongan Aktif')
            ->assertSee('Belum Ada Lowongan Aktif')
            ->assertDontSee('Supply Chain Admin Intern');
    }

    public function test_internships_can_be_searched_filtered_and_only_visible_records_shown(): void
    {
        $this->get('/magang')
            ->assertOk()
            ->assertSee('Web Developer Intern')
            ->assertSee('Data Analyst Intern')
            ->assertSee('Digital Marketing Intern')
            ->assertSee('6 dari 6 Lowongan Ditampilkan')
            ->assertDontSee('Supply Chain Admin Intern')
            ->assertDontSee('Mechanical Engineering Intern')
            ->assertDontSee('Draf Lowongan Internal Audit Intern');

        $this->get('/magang?status=closed')
            ->assertOk()
            ->assertSee('Supply Chain Admin Intern')
            ->assertSee('1 dari 6 Lowongan Ditampilkan')
            ->assertDontSee('Web Developer Intern');

        $this->get('/magang?mode=remote')
            ->assertOk()
            ->assertSee('Web Developer Intern')
            ->assertSee('Software QA Intern')
            ->assertDontSee('UI/UX Design Intern');

        $this->get('/magang?mitra=pt-bank-nusantara-mandiri')
            ->assertOk()
            ->assertSee('Data Analyst Intern')
            ->assertDontSee('Digital Marketing Intern');

        $this->get('/magang?q=bank')
            ->assertOk()
            ->assertSee('Data Analyst Intern')
            ->assertDontSee('Web Developer Intern');

        $this->get('/magang?q=tidak-akan-ketemu')
            ->assertOk()
            ->assertSee('Lowongan Magang Tidak Ditemukan');

        $this->get('/magang?status=tidak-valid')
            ->assertOk()
            ->assertSee('Web Developer Intern')
            ->assertDontSee('Supply Chain Admin Intern');
    }

    public function test_internship_detail_shows_apply_action_and_hides_unpublished_vacancies(): void
    {
        $this->get('/magang/web-developer-intern-pt-nusantara-teknologi-digital')
            ->assertOk()
            ->assertSee('Web Developer Intern')
            ->assertSee('PT Nusantara Teknologi Digital')
            ->assertSee('https://karier.nusantaradigital.co.id/magang/web-developer')
            ->assertSee('rel="noopener noreferrer"', false)
            ->assertSee('Mengembangkan fitur aplikasi web internal')
            ->assertSee('Mahasiswa semester 5 atau 6 jurusan Teknik Informatika')
            ->assertSee('Lamar Sekarang');

        $this->get('/magang/data-analyst-intern-pt-bank-nusantara-mandiri')
            ->assertOk()
            ->assertSee('Data Analyst Intern')
            ->assertSee('Membantu tim analitik dalam mengolah data transaksi');

        $this->get('/magang/draf-lowongan-internal-audit-intern')->assertNotFound();
        $this->get('/magang/mechanical-engineering-intern-pt-manufaktur-presisi-nusantara')->assertNotFound();
        $this->get('/magang/tidak-ada')->assertNotFound();
    }

    public function test_closed_internship_has_disabled_apply_button(): void
    {
        $this->get('/magang/supply-chain-admin-intern-pt-logistik-nusantara-sejahtera')
            ->assertOk()
            ->assertSee('Supply Chain Admin Intern')
            ->assertSee('Ditutup')
            ->assertSee('Lamar Sekarang')
            ->assertSee('disabled', false)
            ->assertSee('Pendaftaran lowongan ini telah ditutup.')
            ->assertDontSee('https://karier.logistiknusantara.co.id/magang/supply-chain-admin', false);
    }

    public function test_internship_with_email_application_shows_mailto_action(): void
    {
        $partner = Partner::where('slug', 'pt-nusantara-teknologi-digital')->firstOrFail();

        $job = Internship::factory()->create([
            'partner_id' => $partner->id,
            'title' => 'Email Application Intern',
            'slug' => 'email-application-intern',
            'apply_url' => null,
            'apply_email' => 'rekrutmen.uji@example.com',
        ]);

        $this->get('/magang/'.$job->slug)
            ->assertOk()
            ->assertSee('Email Application Intern')
            ->assertSee('mailto:rekrutmen.uji@example.com')
            ->assertSee('Lamar Sekarang');
    }

    public function test_footer_shows_only_active_site_links(): void
    {
        $inactive = SiteLink::factory()->inactive()->create(['label' => 'Tautan Nonaktif Footer']);
        $active = SiteLink::factory()->create(['label' => 'Tautan Aktif Footer']);

        $this->get('/')
            ->assertOk()
            ->assertSee('SIAKAD')
            ->assertSee('Tautan Aktif Footer')
            ->assertDontSee($inactive->label);
    }
}
