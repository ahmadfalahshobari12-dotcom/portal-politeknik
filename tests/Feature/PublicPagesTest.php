<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicPagesTest extends TestCase
{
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

    public function test_home_page_shows_key_sections_and_data(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Cetak Talenta Vokasi Siap Kerja')
            ->assertSee('Program Studi Unggulan')
            ->assertSee('Mitra Industri Unggulan')
            ->assertSee('Lowongan Magang Terbaru')
            ->assertSee('Testimoni Mahasiswa')
            ->assertSee('Fasilitas Kampus')
            ->assertSee('Dr. Ir. Hendrawan Kusuma, M.T.');
    }

    public function test_study_programs_can_be_filtered_by_jenjang(): void
    {
        $this->get('/program-studi?jenjang=D4')
            ->assertOk()
            ->assertSee('Teknologi Rekayasa Perangkat Lunak')
            ->assertDontSee('Akuntansi Sektor Publik');

        $this->get('/program-studi?jenjang=D3')
            ->assertOk()
            ->assertSee('Akuntansi Sektor Publik')
            ->assertSee('Teknik Elektronika')
            ->assertDontSee('Teknologi Rekayasa Perangkat Lunak');

        // Nilai jenjang di luar daftar diabaikan (tampilkan semua).
        $this->get('/program-studi?jenjang=S1')
            ->assertOk()
            ->assertSee('Teknologi Rekayasa Perangkat Lunak')
            ->assertSee('Akuntansi Sektor Publik');
    }

    public function test_study_program_detail_and_missing_slug(): void
    {
        $this->get('/program-studi/teknik-otomasi-industri')
            ->assertOk()
            ->assertSee('Teknik Otomasi Industri')
            ->assertSee('Automation Engineer')
            ->assertSee('Laboratorium Otomasi')
            ->assertSee('S.Tr.T');

        $this->get('/program-studi/program-tidak-ada')->assertNotFound();
    }

    public function test_facility_pages_and_missing_slug(): void
    {
        $this->get('/fasilitas')
            ->assertOk()
            ->assertSee('Laboratorium Otomasi')
            ->assertSee('Pusat Komputasi')
            ->assertSee('Perpustakaan');

        $this->get('/fasilitas/pusat-komputasi-keamanan-siber')
            ->assertOk()
            ->assertSee('48 Workstation')
            ->assertSee('Fasilitas Lainnya');

        $this->get('/fasilitas/fasilitas-tidak-ada')->assertNotFound();
    }

    public function test_news_search_and_pagination(): void
    {
        $this->get('/berita')
            ->assertOk()
            ->assertSee('Kontes Mobil Listrik Nasional')
            ->assertSee('18 Mitra Baru')
            ->assertSee('Kuliah Umum Arsitektur Cloud')
            ->assertDontSee('Lini Produksi Mini Berbasis IoT');

        $this->get('/berita?page=2')
            ->assertOk()
            ->assertSee('Lini Produksi Mini Berbasis IoT');

        $this->get('/berita?q=cloud')
            ->assertOk()
            ->assertSee('Kuliah Umum Arsitektur Cloud')
            ->assertDontSee('Kontes Mobil Listrik Nasional');

        $this->get('/berita?q=tidak-akan-ketemu')
            ->assertOk()
            ->assertSee('Berita Tidak Ditemukan');

        $this->get('/berita/tim-vokasi-nusantara-raih-juara-1-kontes-mobil-listrik-nasional')
            ->assertOk()
            ->assertSee('Nusantara EV-04')
            ->assertSee('Berita')
            ->assertSee('Humas Politeknik Nusantara');

        $this->get('/berita/tidak-ada')->assertNotFound();
    }

    public function test_announcement_pages_search_and_missing_slug(): void
    {
        $this->get('/pengumuman')
            ->assertOk()
            ->assertSee('Pembukaan Pendaftaran Magang Industri')
            ->assertSee('Jadwal Ujian Sertifikasi Kompetensi BNSP')
            ->assertDontSee('Beasiswa Prestasi Vokasi');

        $this->get('/pengumuman?page=2')
            ->assertOk()
            ->assertSee('Beasiswa Prestasi Vokasi');

        $this->get('/pengumuman?q=KRS')
            ->assertOk()
            ->assertSee('Pengisian KRS Online')
            ->assertDontSee('Jadwal Ujian Sertifikasi Kompetensi BNSP');

        $this->get('/pengumuman/pembukaan-pendaftaran-magang-industri-semester-genap-2026-2027')
            ->assertOk()
            ->assertSee('Portal Karir')
            ->assertSee('15 Januari 2027');

        $this->get('/pengumuman/tidak-ada')->assertNotFound();
    }

    public function test_partners_can_be_searched_and_filtered(): void
    {
        $this->get('/mitra')
            ->assertOk()
            ->assertSee('PT Telkom Indonesia Tbk')
            ->assertSee('PT Pertamina Hulu Energi');

        $this->get('/mitra?sektor=Energi')
            ->assertOk()
            ->assertSee('PT Schneider Electric Indonesia')
            ->assertSee('PT Pertamina Hulu Energi')
            ->assertDontSee('PT Telkom Indonesia Tbk');

        $this->get('/mitra?kerja_sama=Rekrutmen')
            ->assertOk()
            ->assertSee('PT Astra International Tbk')
            ->assertSee('PT GoTo Gojek Tokopedia Tbk')
            ->assertDontSee('PT Telkom Indonesia Tbk');

        $this->get('/mitra?q=Telkom')
            ->assertOk()
            ->assertSee('PT Telkom Indonesia Tbk')
            ->assertDontSee('PT Astra International Tbk');

        $this->get('/mitra?q=tidak-akan-ketemu')
            ->assertOk()
            ->assertSee('Mitra Industri Tidak Ditemukan');
    }

    public function test_partner_detail_shows_profile_and_active_vacancies(): void
    {
        $this->get('/mitra/pt-telkom-indonesia-tbk')
            ->assertOk()
            ->assertSee('PT Telkom Indonesia (Persero) Tbk')
            ->assertSee('https://www.telkom.co.id')
            ->assertSee('Junior Cloud Engineer Intern')
            ->assertSee('145+')
            ->assertSee('Lowongan Magang di Mitra Ini')
            ->assertSee('1 Lowongan Aktif')
            ->assertSee('1 Posisi Aktif Tersedia');

        // Mitra dengan lowongan yang seluruhnya ditutup menghitung 0 lowongan aktif.
        $this->get('/mitra')
            ->assertOk()
            ->assertSee('1 Lowongan Aktif')
            ->assertSee('0 Lowongan Aktif');

        // PHE hanya punya lowongan yang sudah ditutup, tidak muncul di daftar aktif.
        $this->get('/mitra/pt-pertamina-hulu-energi')
            ->assertOk()
            ->assertSee('Belum Ada Lowongan Aktif')
            ->assertDontSee('Instrumentation &amp; Control Intern', false);

        $this->get('/mitra/mitra-tidak-ada')->assertNotFound();
    }

    public function test_internships_can_be_searched_and_filtered(): void
    {
        $this->get('/magang')
            ->assertOk()
            ->assertSee('Junior Cloud Engineer Intern')
            ->assertSee('Instrumentation &amp; Control Intern', false)
            ->assertSee('6 dari 6 Lowongan Ditampilkan');

        $this->get('/magang?mode=remote')
            ->assertOk()
            ->assertSee('Performance Marketing Intern')
            ->assertDontSee('Junior Cloud Engineer Intern');

        $this->get('/magang?status=closed')
            ->assertOk()
            ->assertSee('Instrumentation &amp; Control Intern', false)
            ->assertDontSee('Junior Cloud Engineer Intern');

        $this->get('/magang?mitra=pt-astra-international-tbk')
            ->assertOk()
            ->assertSee('PLC Automation Intern')
            ->assertDontSee('Performance Marketing Intern');

        $this->get('/magang?q=cloud')
            ->assertOk()
            ->assertSee('Junior Cloud Engineer Intern')
            ->assertDontSee('PLC Automation Intern');

        $this->get('/magang?q=tidak-akan-ketemu')
            ->assertOk()
            ->assertSee('Lowongan Magang Tidak Ditemukan');
    }

    public function test_internship_detail_links_to_official_external_url_or_email(): void
    {
        // Lowongan dengan URL pendaftaran eksternal.
        $this->get('/magang/junior-cloud-engineer-intern')
            ->assertOk()
            ->assertSee('Lamar Sekarang')
            ->assertSee('href="https://www.telkom.co.id/karir"', false)
            ->assertSee('rel="noopener noreferrer"', false)
            ->assertSee('Deskripsi Tugas')
            ->assertSee('Persyaratan Pelamar')
            ->assertSee('Rp 2.500.000 / bln');

        // Lowongan dengan pendaftaran via email resmi mitra.
        $this->get('/magang/plc-automation-intern')
            ->assertOk()
            ->assertSee('Lamar Sekarang')
            ->assertSee('href="mailto:rekrutmen@astra.co.id"', false)
            ->assertSee('Kirim lamaran melalui email resmi mitra');

        $this->get('/magang/tidak-ada')->assertNotFound();
    }

    public function test_closed_internship_has_disabled_apply_button(): void
    {
        $this->get('/magang/instrumentation-control-intern')
            ->assertOk()
            ->assertSee('Instrumentation &amp; Control Intern', false)
            ->assertSee('Ditutup')
            ->assertSee('Lamar Sekarang')
            ->assertSee('disabled', false)
            ->assertSee('Pendaftaran lowongan ini telah ditutup')
            ->assertDontSee('mailto:rekrutmen@phe.pertamina.com', false);
    }
}
