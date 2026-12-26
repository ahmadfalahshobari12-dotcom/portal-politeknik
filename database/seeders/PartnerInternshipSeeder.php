<?php

namespace Database\Seeders;

use App\Models\Internship;
use App\Models\Partner;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PartnerInternshipSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $partners = [
                [
                    'name' => 'PT Nusantara Teknologi Digital',
                    'slug' => 'pt-nusantara-teknologi-digital',
                    'sector' => 'Teknologi Informasi',
                    'cooperation_type' => 'Kerja Sama Magang',
                    'description' => 'Perusahaan pengembang solusi perangkat lunak dan transformasi digital untuk sektor perbankan, ritel, dan pemerintahan.',
                    'website' => 'https://nusantaradigital.co.id',
                    'email' => 'partnership@nusantaradigital.co.id',
                    'phone' => '021-5550101',
                    'is_active' => true,
                ],
                [
                    'name' => 'PT Bank Nusantara Mandiri',
                    'slug' => 'pt-bank-nusantara-mandiri',
                    'sector' => 'Perbankan',
                    'cooperation_type' => 'MoU',
                    'description' => 'Bank nasional yang melayani segmen ritel, UMKM, dan korporasi dengan jaringan cabang di seluruh Indonesia.',
                    'website' => 'https://banknusantaramandiri.co.id',
                    'email' => 'humancapital@banknusantaramandiri.co.id',
                    'phone' => '021-5550202',
                    'is_active' => true,
                ],
                [
                    'name' => 'PT Logistik Nusantara Sejahtera',
                    'slug' => 'pt-logistik-nusantara-sejahtera',
                    'sector' => 'Logistik',
                    'cooperation_type' => 'Kerja Sama Magang',
                    'description' => 'Penyedia layanan pergudangan, distribusi, dan pengiriman barang antarpulau dengan armada modern.',
                    'website' => 'https://logistiknusantara.co.id',
                    'email' => 'hrd@logistiknusantara.co.id',
                    'phone' => '021-5550303',
                    'is_active' => true,
                ],
                [
                    'name' => 'CV Kreasi Digital Nusantara',
                    'slug' => 'cv-kreasi-digital-nusantara',
                    'sector' => 'Ekonomi Kreatif',
                    'cooperation_type' => 'MoA',
                    'description' => 'Studio kreatif yang bergerak di bidang desain grafis, pemasaran digital, dan produksi konten multimedia.',
                    'website' => 'https://kreasidigital.id',
                    'email' => 'hello@kreasidigital.id',
                    'phone' => '022-5550404',
                    'is_active' => true,
                ],
                [
                    'name' => 'PT Energi Surya Nusantara',
                    'slug' => 'pt-energi-surya-nusantara',
                    'sector' => 'Energi Terbarukan',
                    'cooperation_type' => 'MoU',
                    'description' => 'Perusahaan yang mengembangkan pembangkit listrik tenaga surya dan solusi efisiensi energi untuk industri.',
                    'website' => 'https://energisurya.co.id',
                    'email' => 'career@energisurya.co.id',
                    'phone' => '022-5550505',
                    'is_active' => true,
                ],
                [
                    'name' => 'PT Manufaktur Presisi Nusantara',
                    'slug' => 'pt-manufaktur-presisi-nusantara',
                    'sector' => 'Manufaktur',
                    'cooperation_type' => 'Kerja Sama Magang',
                    'description' => 'Produsen komponen mesin presisi untuk industri otomotif dan elektronik. Kemitraan sedang dalam proses pembaruan.',
                    'website' => 'https://manufakturpresisi.co.id',
                    'email' => 'hr@manufakturpresisi.co.id',
                    'phone' => '026-5550606',
                    'is_active' => false,
                ],
            ];

            $partnerIds = [];

            foreach ($partners as $partner) {
                $record = Partner::updateOrCreate(
                    ['slug' => $partner['slug']],
                    $partner
                );

                $partnerIds[$partner['slug']] = $record->id;
            }

            $internships = [
                [
                    'partner_slug' => 'pt-nusantara-teknologi-digital',
                    'title' => 'Web Developer Intern',
                    'slug' => 'web-developer-intern-pt-nusantara-teknologi-digital',
                    'description' => 'Mengembangkan fitur aplikasi web internal menggunakan framework modern, melakukan pengujian, dan berkolaborasi dalam tim produk.',
                    'requirements' => "Mahasiswa semester 5 atau 6 jurusan Teknik Informatika atau Rekayasa Perangkat Lunak.\nMenguasai dasar HTML, CSS, JavaScript, dan basis data relasional.\nMampu bekerja dalam tim dan komunikatif.",
                    'location' => 'Jakarta Selatan',
                    'work_mode' => Internship::WORK_MODE_REMOTE,
                    'duration' => '6 Bulan',
                    'deadline' => '2027-01-20',
                    'apply_url' => 'https://karier.nusantaradigital.co.id/magang/web-developer',
                    'apply_email' => 'magang@nusantaradigital.co.id',
                    'status' => Internship::STATUS_OPEN,
                    'is_published' => true,
                ],
                [
                    'partner_slug' => 'pt-nusantara-teknologi-digital',
                    'title' => 'UI/UX Design Intern',
                    'slug' => 'ui-ux-design-intern-pt-nusantara-teknologi-digital',
                    'description' => 'Melakukan riset pengguna, membuat wireframe dan prototipe antarmuka, serta berkolaborasi dengan tim pengembang.',
                    'requirements' => "Mahasiswa semester 5 atau 6.\nMemiliki portofolio desain antarmuka.\nTerbiasa menggunakan Figma.",
                    'location' => 'Jakarta Selatan',
                    'work_mode' => Internship::WORK_MODE_HYBRID,
                    'duration' => '6 Bulan',
                    'deadline' => '2027-01-25',
                    'apply_url' => 'https://karier.nusantaradigital.co.id/magang/ui-ux-design',
                    'apply_email' => 'magang@nusantaradigital.co.id',
                    'status' => Internship::STATUS_OPEN,
                    'is_published' => true,
                ],
                [
                    'partner_slug' => 'pt-bank-nusantara-mandiri',
                    'title' => 'Data Analyst Intern',
                    'slug' => 'data-analyst-intern-pt-bank-nusantara-mandiri',
                    'description' => 'Membantu tim analitik dalam mengolah data transaksi, membuat laporan berkala, dan menyusun dashboard sederhana.',
                    'requirements' => "Mahasiswa semester 5 atau 6 jurusan Akuntansi, Manajemen, atau Teknik Informatika.\nMemahami spreadsheet lanjutan dan dasar SQL.\nTeliti dalam mengolah data.",
                    'location' => 'Jakarta Pusat',
                    'work_mode' => Internship::WORK_MODE_ONSITE,
                    'duration' => '6 Bulan',
                    'deadline' => '2027-01-18',
                    'apply_url' => 'https://karier.banknusantaramandiri.co.id/magang/data-analyst',
                    'apply_email' => 'rekrutmen@banknusantaramandiri.co.id',
                    'status' => Internship::STATUS_OPEN,
                    'is_published' => true,
                ],
                [
                    'partner_slug' => 'pt-logistik-nusantara-sejahtera',
                    'title' => 'Supply Chain Admin Intern',
                    'slug' => 'supply-chain-admin-intern-pt-logistik-nusantara-sejahtera',
                    'description' => 'Mendukung administrasi pengiriman, pencatatan dokumen gudang, dan koordinasi dengan mitra ekspedisi.',
                    'requirements' => "Mahasiswa semester 5 atau 6 jurusan Manajemen Bisnis atau Akuntansi.\nMenguasai Microsoft Office.\nMemiliki kemampuan koordinasi yang baik.",
                    'location' => 'Bekasi',
                    'work_mode' => Internship::WORK_MODE_ONSITE,
                    'duration' => '3 Bulan',
                    'deadline' => '2026-11-30',
                    'apply_url' => 'https://karier.logistiknusantara.co.id/magang/supply-chain-admin',
                    'apply_email' => 'hrd@logistiknusantara.co.id',
                    'status' => Internship::STATUS_CLOSED,
                    'is_published' => true,
                ],
                [
                    'partner_slug' => 'cv-kreasi-digital-nusantara',
                    'title' => 'Digital Marketing Intern',
                    'slug' => 'digital-marketing-intern-cv-kreasi-digital-nusantara',
                    'description' => 'Mengelola konten media sosial, menyusun kalender konten, dan menganalisis performa kampanye digital klien.',
                    'requirements' => "Mahasiswa semester 5 atau 6.\nMemahami platform media sosial dan copywriting dasar.\nKreatif dan mampu bekerja dengan tenggat.",
                    'location' => 'Bandung',
                    'work_mode' => Internship::WORK_MODE_HYBRID,
                    'duration' => '4 Bulan',
                    'deadline' => '2027-02-05',
                    'apply_url' => 'https://kreasidigital.id/karier/digital-marketing-intern',
                    'apply_email' => 'hello@kreasidigital.id',
                    'status' => Internship::STATUS_OPEN,
                    'is_published' => true,
                ],
                [
                    'partner_slug' => 'pt-energi-surya-nusantara',
                    'title' => 'Solar Energy Technician Intern',
                    'slug' => 'solar-energy-technician-intern-pt-energi-surya-nusantara',
                    'description' => 'Membantu instalasi dan pemeliharaan panel surya di lokasi proyek serta pencatatan hasil pengukuran.',
                    'requirements' => "Mahasiswa semester 5 atau 6 jurusan Teknik Mesin atau Teknik Elektro.\nBersedia bekerja di lapangan.\nMemahami dasar keselamatan kerja.",
                    'location' => 'Bandung',
                    'work_mode' => Internship::WORK_MODE_ONSITE,
                    'duration' => '6 Bulan',
                    'deadline' => '2027-02-10',
                    'apply_url' => 'https://energisurya.co.id/karier/solar-technician-intern',
                    'apply_email' => 'career@energisurya.co.id',
                    'status' => Internship::STATUS_OPEN,
                    'is_published' => true,
                ],
                [
                    'partner_slug' => 'pt-nusantara-teknologi-digital',
                    'title' => 'Software QA Intern',
                    'slug' => 'software-qa-intern-pt-nusantara-teknologi-digital',
                    'description' => 'Menyusun skenario pengujian, melakukan pengujian fungsional aplikasi, dan melaporkan temuan bug kepada tim pengembang.',
                    'requirements' => "Mahasiswa semester 5 atau 6 jurusan Teknik Informatika.\nMemahami konsep dasar pengujian perangkat lunak.\nTeliti dan terdokumentasi.",
                    'location' => 'Jakarta Selatan',
                    'work_mode' => Internship::WORK_MODE_REMOTE,
                    'duration' => '6 Bulan',
                    'deadline' => '2027-01-30',
                    'apply_url' => 'https://karier.nusantaradigital.co.id/magang/software-qa',
                    'apply_email' => 'magang@nusantaradigital.co.id',
                    'status' => Internship::STATUS_OPEN,
                    'is_published' => true,
                ],
                [
                    'partner_slug' => 'pt-manufaktur-presisi-nusantara',
                    'title' => 'Mechanical Engineering Intern',
                    'slug' => 'mechanical-engineering-intern-pt-manufaktur-presisi-nusantara',
                    'description' => 'Membantu proses perawatan mesin produksi, pengukuran kualitas komponen, dan dokumentasi teknis.',
                    'requirements' => "Mahasiswa semester 5 atau 6 jurusan Teknik Mesin.\nMemahami gambar teknik dan alat ukur presisi.\nDisiplin terhadap prosedur keselamatan.",
                    'location' => 'Cirebon',
                    'work_mode' => Internship::WORK_MODE_ONSITE,
                    'duration' => '6 Bulan',
                    'deadline' => '2027-02-15',
                    'apply_url' => 'https://manufakturpresisi.co.id/karier/mechanical-intern',
                    'apply_email' => 'hr@manufakturpresisi.co.id',
                    'status' => Internship::STATUS_OPEN,
                    'is_published' => true,
                ],
                [
                    'partner_slug' => 'pt-bank-nusantara-mandiri',
                    'title' => 'Draf Lowongan Internal Audit Intern',
                    'slug' => 'draf-lowongan-internal-audit-intern',
                    'description' => 'Draf lowongan yang belum dipublikasikan karena masih menunggu persetujuan mitra.',
                    'requirements' => "Mahasiswa semester 6 jurusan Akuntansi.\nMemahami dasar audit internal.",
                    'location' => 'Jakarta Pusat',
                    'work_mode' => Internship::WORK_MODE_ONSITE,
                    'duration' => '3 Bulan',
                    'deadline' => '2027-02-20',
                    'apply_url' => null,
                    'apply_email' => 'rekrutmen@banknusantaramandiri.co.id',
                    'status' => Internship::STATUS_OPEN,
                    'is_published' => false,
                ],
            ];

            foreach ($internships as $internship) {
                $partnerSlug = $internship['partner_slug'];
                unset($internship['partner_slug']);

                Internship::updateOrCreate(
                    ['slug' => $internship['slug']],
                    $internship + ['partner_id' => $partnerIds[$partnerSlug]]
                );
            }
        });
    }
}
