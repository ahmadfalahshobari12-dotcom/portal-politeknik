<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Internship;
use App\Models\Page;
use App\Models\Partner;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        config(['filesystems.default' => 'public']);
        Storage::fake('public');

        $this->admin = User::factory()->admin()->create(['name' => 'Admin Uji']);
    }

    private function png(string $name = 'gambar.png'): UploadedFile
    {
        $content = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='
        );

        return UploadedFile::fake()->createWithContent($name, $content);
    }

    private function pdf(string $name = 'dokumen.pdf'): UploadedFile
    {
        return UploadedFile::fake()->create($name, 20, 'application/pdf');
    }

    public function test_admin_can_open_create_and_edit_forms_for_all_modules(): void
    {
        $modules = [
            'hero-slides' => HeroSlide::factory()->create(),
            'pages' => Page::factory()->create(),
            'posts' => Post::factory()->create(['user_id' => $this->admin->id]),
            'study-programs' => StudyProgram::factory()->create(),
            'facilities' => Facility::factory()->create(),
            'testimonials' => Testimonial::factory()->create(),
            'site-links' => SiteLink::factory()->create(),
            'partners' => Partner::factory()->create(),
            'internships' => Internship::factory()->create(),
            'users' => User::factory()->create(),
        ];

        $this->actingAs($this->admin);

        foreach ($modules as $module => $record) {
            $this->get(route("admin.{$module}.create"))->assertOk();
            $this->get(route("admin.{$module}.edit", $record->id))->assertOk();
        }
    }

    public function test_admin_can_manage_hero_slides_including_image_upload(): void
    {
        $this->actingAs($this->admin);

        $payload = [
            'title' => 'Judul Slide Uji',
            'subtitle' => 'Subjudul slide uji',
            'link_url' => '/magang',
            'button_text' => 'Cari Magang Uji',
            'sort_order' => 2,
            'is_active' => '1',
        ];

        $this->post(route('admin.hero-slides.store'), $payload + ['image' => $this->png()])
            ->assertRedirect(route('admin.hero-slides.index'))
            ->assertSessionHasNoErrors();

        $slide = HeroSlide::where('title', 'Judul Slide Uji')->firstOrFail();
        $this->assertNotNull($slide->image);
        Storage::disk('public')->assertExists($slide->image);

        $this->get('/')
            ->assertOk()
            ->assertSee('Judul Slide Uji')
            ->assertSee('Cari Magang Uji');

        $this->get('/admin/hero-slides?q=Slide+Uji')
            ->assertOk()
            ->assertSee('Judul Slide Uji');

        // Memperbarui tanpa gambar baru mempertahankan gambar lama.
        $updatePayload = array_merge($payload, [
            'title' => 'Judul Slide Diperbarui',
            'is_active' => '0',
        ]);

        $this->put(route('admin.hero-slides.update', $slide->id), $updatePayload)
            ->assertRedirect(route('admin.hero-slides.index'))
            ->assertSessionHasNoErrors();

        $slide->refresh();
        $this->assertSame('Judul Slide Diperbarui', $slide->title);
        $this->assertFalse($slide->is_active);
        $this->assertNotNull($slide->image);
        Storage::disk('public')->assertExists($slide->image);

        $this->get('/')->assertOk()->assertDontSee('Judul Slide Diperbarui');

        $this->put(route('admin.hero-slides.update', $slide->id), array_merge($updatePayload, ['is_active' => '1']))
            ->assertRedirect(route('admin.hero-slides.index'));

        $this->get('/')->assertOk()->assertSee('Judul Slide Diperbarui');

        // Validasi server: judul wajib dan gambar harus gambar yang valid.
        $this->post(route('admin.hero-slides.store'), array_merge($payload, ['title' => '']))
            ->assertSessionHasErrors('title');

        $this->post(route('admin.hero-slides.store'), array_merge($payload, ['title' => 'Slide Gambar Salah', 'image' => $this->pdf()]))
            ->assertSessionHasErrors('image');

        $imagePath = $slide->image;

        $this->delete(route('admin.hero-slides.destroy', $slide->id))
            ->assertRedirect(route('admin.hero-slides.index'));

        $this->assertDatabaseMissing('hero_slides', ['id' => $slide->id]);
        Storage::disk('public')->assertMissing($imagePath);
        $this->get('/')->assertOk()->assertDontSee('Judul Slide Diperbarui');
    }

    public function test_admin_can_manage_pages_with_unique_slug_ignoring_own_id(): void
    {
        $this->actingAs($this->admin);

        $payload = [
            'title' => 'Kebijakan Mutu Uji',
            'slug' => 'kebijakan-mutu-uji',
            'meta_description' => 'Ringkasan kebijakan mutu.',
            'body' => "Paragraf pertama kebijakan mutu.\n\nParagraf kedua kebijakan mutu.",
            'is_published' => '1',
        ];

        $this->post(route('admin.pages.store'), $payload)
            ->assertRedirect(route('admin.pages.index'))
            ->assertSessionHasNoErrors();

        $page = Page::where('slug', 'kebijakan-mutu-uji')->firstOrFail();

        $this->get('/profil')
            ->assertOk()
            ->assertSee('Kebijakan Mutu Uji')
            ->assertSee('Paragraf pertama kebijakan mutu.');

        $this->get('/admin/pages?q=Kebijakan+Mutu')
            ->assertOk()
            ->assertSee('Kebijakan Mutu Uji');

        // Slug sendiri boleh dipertahankan saat update.
        $this->put(route('admin.pages.update', $page->id), array_merge($payload, [
            'title' => 'Kebijakan Mutu Diperbarui',
            'is_published' => '0',
        ]))
            ->assertRedirect(route('admin.pages.index'))
            ->assertSessionHasNoErrors();

        $page->refresh();
        $this->assertSame('Kebijakan Mutu Diperbarui', $page->title);
        $this->assertSame('kebijakan-mutu-uji', $page->slug);
        $this->assertFalse($page->is_published);

        $this->get('/profil')->assertOk()->assertDontSee('Kebijakan Mutu Diperbarui');

        // Slug yang dipakai halaman lain harus ditolak.
        $other = Page::factory()->create(['slug' => 'halaman-lain', 'title' => 'Halaman Lain']);

        $this->post(route('admin.pages.store'), array_merge($payload, [
            'title' => 'Halaman Duplikat',
            'slug' => $other->slug,
        ]))->assertSessionHasErrors('slug');

        $this->put(route('admin.pages.update', $page->id), array_merge($payload, [
            'title' => 'Kebijakan Mutu Diperbarui',
            'slug' => $other->slug,
        ]))->assertSessionHasErrors('slug');

        $this->assertSame('kebijakan-mutu-uji', $page->fresh()->slug);

        $this->post(route('admin.pages.store'), array_merge($payload, [
            'title' => '',
            'slug' => 'tanpa-judul',
        ]))->assertSessionHasErrors('title');

        $this->delete(route('admin.pages.destroy', $page->id))
            ->assertRedirect(route('admin.pages.index'));

        $this->assertDatabaseMissing('pages', ['id' => $page->id]);
    }

    public function test_admin_can_manage_study_programs_and_visibility_controls_public_pages(): void
    {
        $this->actingAs($this->admin);

        $payload = [
            'name' => 'D4 Teknologi Uji Terapan',
            'slug' => 'd4-teknologi-uji-terapan',
            'degree' => 'D4',
            'duration' => '8 Semester',
            'accreditation' => 'Baik Sekali',
            'description' => 'Deskripsi program studi teknologi uji terapan.',
            'sort_order' => 1,
            'is_active' => '1',
        ];

        $this->post(route('admin.study-programs.store'), $payload + ['image' => $this->png()])
            ->assertRedirect(route('admin.study-programs.index'))
            ->assertSessionHasNoErrors();

        $program = StudyProgram::where('slug', 'd4-teknologi-uji-terapan')->firstOrFail();
        $this->assertNotNull($program->image);
        Storage::disk('public')->assertExists($program->image);

        $this->get('/program-studi')
            ->assertOk()
            ->assertSee('D4 Teknologi Uji Terapan');

        $this->get('/program-studi?jenjang=D4')
            ->assertOk()
            ->assertSee('D4 Teknologi Uji Terapan');

        $this->get('/program-studi/d4-teknologi-uji-terapan')
            ->assertOk()
            ->assertSee('D4 Teknologi Uji Terapan')
            ->assertSee('Deskripsi program studi teknologi uji terapan.')
            ->assertSee('8 Semester')
            ->assertSee('Baik Sekali');

        $this->get('/admin/study-programs?q=Teknologi+Uji')
            ->assertOk()
            ->assertSee('D4 Teknologi Uji Terapan');

        $imagePath = $program->image;

        // Nonaktifkan: gambar tetap tersimpan, halaman publik menyembunyikan prodi.
        $this->put(route('admin.study-programs.update', $program->id), array_merge($payload, [
            'name' => 'D4 Teknologi Uji Diperbarui',
            'is_active' => '0',
        ]))->assertRedirect(route('admin.study-programs.index'))
            ->assertSessionHasNoErrors();

        $program->refresh();
        $this->assertSame('D4 Teknologi Uji Diperbarui', $program->name);
        $this->assertSame('d4-teknologi-uji-terapan', $program->slug);
        $this->assertSame($imagePath, $program->image);

        $this->get('/program-studi')->assertOk()->assertDontSee('D4 Teknologi Uji Diperbarui');
        $this->get('/program-studi/d4-teknologi-uji-terapan')->assertNotFound();

        // Aktifkan kembali sambil menghapus gambar.
        $this->put(route('admin.study-programs.update', $program->id), array_merge($payload, [
            'name' => 'D4 Teknologi Uji Diperbarui',
            'is_active' => '1',
            'remove_image' => '1',
        ]))->assertRedirect(route('admin.study-programs.index'))
            ->assertSessionHasNoErrors();

        $program->refresh();
        $this->assertTrue($program->is_active);
        $this->assertNull($program->image);
        Storage::disk('public')->assertMissing($imagePath);

        $this->get('/program-studi/d4-teknologi-uji-terapan')
            ->assertOk()
            ->assertSee('D4 Teknologi Uji Diperbarui');

        // Validasi slug unik dan jenjang.
        $other = StudyProgram::factory()->create(['slug' => 'prodi-lain']);

        $this->post(route('admin.study-programs.store'), array_merge($payload, [
            'name' => 'Prodi Duplikat',
            'slug' => $other->slug,
        ]))->assertSessionHasErrors('slug');

        $this->post(route('admin.study-programs.store'), array_merge($payload, [
            'name' => 'Prodi Jenjang Salah',
            'slug' => 'prodi-jenjang-salah',
            'degree' => 'S1',
        ]))->assertSessionHasErrors('degree');

        $this->delete(route('admin.study-programs.destroy', $program->id))
            ->assertRedirect(route('admin.study-programs.index'));

        $this->assertDatabaseMissing('study_programs', ['id' => $program->id]);
        $this->get('/program-studi/d4-teknologi-uji-terapan')->assertNotFound();
    }

    public function test_admin_can_manage_facilities_including_image_replacement_and_removal(): void
    {
        $this->actingAs($this->admin);

        $payload = [
            'name' => 'Laboratorium Uji Coba',
            'slug' => 'laboratorium-uji-coba',
            'description' => 'Deskripsi fasilitas laboratorium uji coba.',
            'sort_order' => 3,
            'is_active' => '1',
        ];

        $this->post(route('admin.facilities.store'), $payload + ['image' => $this->png()])
            ->assertRedirect(route('admin.facilities.index'))
            ->assertSessionHasNoErrors();

        $facility = Facility::where('slug', 'laboratorium-uji-coba')->firstOrFail();
        $firstImage = $facility->image;
        $this->assertNotNull($firstImage);
        Storage::disk('public')->assertExists($firstImage);

        $this->get('/fasilitas')
            ->assertOk()
            ->assertSee('Laboratorium Uji Coba');

        $this->get('/fasilitas/laboratorium-uji-coba')
            ->assertOk()
            ->assertSee('Deskripsi fasilitas laboratorium uji coba.');

        $this->get('/admin/facilities?q=Laboratorium+Uji')
            ->assertOk()
            ->assertSee('Laboratorium Uji Coba');

        // Ganti gambar: gambar lama dihapus.
        $this->put(route('admin.facilities.update', $facility->id), array_merge($payload, [
            'name' => 'Laboratorium Uji Diperbarui',
            'image' => $this->png('pengganti.png'),
        ]))->assertRedirect(route('admin.facilities.index'))
            ->assertSessionHasNoErrors();

        $facility->refresh();
        $secondImage = $facility->image;
        $this->assertSame('Laboratorium Uji Diperbarui', $facility->name);
        $this->assertNotSame($firstImage, $secondImage);
        Storage::disk('public')->assertMissing($firstImage);
        Storage::disk('public')->assertExists($secondImage);

        $this->get('/fasilitas/laboratorium-uji-coba')
            ->assertOk()
            ->assertSee('Laboratorium Uji Diperbarui');

        // Hapus gambar saat update.
        $this->put(route('admin.facilities.update', $facility->id), array_merge($payload, [
            'name' => 'Laboratorium Uji Diperbarui',
            'remove_image' => '1',
        ]))->assertRedirect(route('admin.facilities.index'));

        $facility->refresh();
        $this->assertNull($facility->image);
        Storage::disk('public')->assertMissing($secondImage);

        // Validasi gambar, slug unik, dan nama wajib.
        $this->post(route('admin.facilities.store'), array_merge($payload, [
            'name' => 'Fasilitas Gambar Salah',
            'slug' => 'fasilitas-gambar-salah',
            'image' => $this->pdf(),
        ]))->assertSessionHasErrors('image');

        $other = Facility::factory()->create(['slug' => 'fasilitas-lain']);

        $this->post(route('admin.facilities.store'), array_merge($payload, [
            'name' => 'Fasilitas Duplikat',
            'slug' => $other->slug,
        ]))->assertSessionHasErrors('slug');

        $this->post(route('admin.facilities.store'), array_merge($payload, [
            'name' => '',
            'slug' => 'fasilitas-tanpa-nama',
        ]))->assertSessionHasErrors('name');

        // Upload ulang gambar lalu hapus fasilitas: file ikut dihapus.
        $this->put(route('admin.facilities.update', $facility->id), array_merge($payload, [
            'name' => 'Laboratorium Uji Diperbarui',
            'image' => $this->png('hapus.png'),
        ]))->assertRedirect(route('admin.facilities.index'));

        $imageToDelete = $facility->fresh()->image;
        $this->assertNotNull($imageToDelete);
        Storage::disk('public')->assertExists($imageToDelete);

        $this->delete(route('admin.facilities.destroy', $facility->id))
            ->assertRedirect(route('admin.facilities.index'));

        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);
        Storage::disk('public')->assertMissing($imageToDelete);
        $this->get('/fasilitas/laboratorium-uji-coba')->assertNotFound();
    }

    public function test_admin_can_manage_testimonials_including_photo(): void
    {
        $this->actingAs($this->admin);

        $payload = [
            'name' => 'Nadia Uji',
            'role' => 'Alumni Uji',
            'company' => 'PT Uji Karier',
            'quote' => 'Kutipan testimoni pertama yang tampil di beranda.',
            'sort_order' => 1,
            'is_active' => '1',
        ];

        $this->post(route('admin.testimonials.store'), $payload + ['photo' => $this->png('foto.png')])
            ->assertRedirect(route('admin.testimonials.index'))
            ->assertSessionHasNoErrors();

        $testimonial = Testimonial::where('name', 'Nadia Uji')->firstOrFail();
        $firstPhoto = $testimonial->photo;
        $this->assertNotNull($firstPhoto);
        Storage::disk('public')->assertExists($firstPhoto);

        $this->get('/')
            ->assertOk()
            ->assertSee('Nadia Uji')
            ->assertSee('Kutipan testimoni pertama yang tampil di beranda.')
            ->assertSee('PT Uji Karier');

        $this->get('/admin/testimonials?q=Nadia')
            ->assertOk()
            ->assertSee('Nadia Uji');

        // Nonaktifkan: foto dipertahankan, testimoni hilang dari beranda.
        $this->put(route('admin.testimonials.update', $testimonial->id), array_merge($payload, [
            'quote' => 'Kutipan testimoni yang diperbarui.',
            'is_active' => '0',
        ]))->assertRedirect(route('admin.testimonials.index'))
            ->assertSessionHasNoErrors();

        $testimonial->refresh();
        $this->assertSame('Kutipan testimoni yang diperbarui.', $testimonial->quote);
        $this->assertSame($firstPhoto, $testimonial->photo);
        $this->assertFalse($testimonial->is_active);
        $this->get('/')->assertOk()->assertDontSee('Kutipan testimoni yang diperbarui.');

        // Aktifkan kembali sambil menghapus foto.
        $this->put(route('admin.testimonials.update', $testimonial->id), array_merge($payload, [
            'quote' => 'Kutipan testimoni yang diperbarui.',
            'is_active' => '1',
            'remove_photo' => '1',
        ]))->assertRedirect(route('admin.testimonials.index'));

        $testimonial->refresh();
        $this->assertTrue($testimonial->is_active);
        $this->assertNull($testimonial->photo);
        Storage::disk('public')->assertMissing($firstPhoto);
        $this->get('/')->assertOk()->assertSee('Kutipan testimoni yang diperbarui.');

        // Validasi.
        $this->post(route('admin.testimonials.store'), array_merge($payload, [
            'name' => 'Tanpa Kutipan',
            'quote' => '',
        ]))->assertSessionHasErrors('quote');

        $this->post(route('admin.testimonials.store'), array_merge($payload, [
            'name' => 'Foto Salah',
            'quote' => 'Kutipan dengan foto salah.',
            'photo' => $this->pdf(),
        ]))->assertSessionHasErrors('photo');

        // Upload foto lagi lalu hapus testimoni: file ikut dihapus.
        $this->put(route('admin.testimonials.update', $testimonial->id), array_merge($payload, [
            'quote' => 'Kutipan testimoni yang diperbarui.',
            'photo' => $this->png('foto-hapus.png'),
        ]))->assertRedirect(route('admin.testimonials.index'));

        $photoToDelete = $testimonial->fresh()->photo;
        $this->assertNotNull($photoToDelete);
        Storage::disk('public')->assertExists($photoToDelete);

        $this->delete(route('admin.testimonials.destroy', $testimonial->id))
            ->assertRedirect(route('admin.testimonials.index'));

        $this->assertDatabaseMissing('testimonials', ['id' => $testimonial->id]);
        Storage::disk('public')->assertMissing($photoToDelete);
        $this->get('/')->assertOk()->assertDontSee('Kutipan testimoni yang diperbarui.');
    }

    public function test_admin_can_manage_site_links_and_footer_follows_active_links(): void
    {
        $this->actingAs($this->admin);

        $payload = [
            'label' => 'Portal Uji',
            'url' => 'https://portal-uji.example.com',
            'category' => SiteLink::CATEGORY_SOSIAL,
            'sort_order' => 1,
            'is_active' => '1',
        ];

        $this->post(route('admin.site-links.store'), $payload)
            ->assertRedirect(route('admin.site-links.index'))
            ->assertSessionHasNoErrors();

        $link = SiteLink::where('label', 'Portal Uji')->firstOrFail();

        $this->get('/')
            ->assertOk()
            ->assertSee('Portal Uji')
            ->assertSee('https://portal-uji.example.com');

        $this->get('/admin/site-links?q=Portal+Uji')
            ->assertOk()
            ->assertSee('Portal Uji');

        $this->put(route('admin.site-links.update', $link->id), array_merge($payload, [
            'label' => 'Portal Uji Diperbarui',
            'url' => 'https://portal-baru.example.com',
            'is_active' => '0',
        ]))->assertRedirect(route('admin.site-links.index'))
            ->assertSessionHasNoErrors();

        $link->refresh();
        $this->assertSame('Portal Uji Diperbarui', $link->label);
        $this->assertFalse($link->is_active);

        $this->get('/')
            ->assertOk()
            ->assertSee('Belum ada tautan resmi yang aktif.')
            ->assertDontSee('Portal Uji Diperbarui');

        $this->get('/admin/site-links?q=Portal+Uji')
            ->assertOk()
            ->assertSee('Portal Uji Diperbarui')
            ->assertSee('Nonaktif');

        $this->put(route('admin.site-links.update', $link->id), array_merge($payload, [
            'label' => 'Portal Uji Diperbarui',
            'url' => 'https://portal-baru.example.com',
            'is_active' => '1',
        ]))->assertRedirect(route('admin.site-links.index'));

        $this->get('/')
            ->assertOk()
            ->assertSee('Portal Uji Diperbarui')
            ->assertSee('https://portal-baru.example.com');

        $this->post(route('admin.site-links.store'), array_merge($payload, [
            'label' => 'Kategori Salah',
            'category' => 'kategori-tidak-ada',
        ]))->assertSessionHasErrors('category');

        $this->post(route('admin.site-links.store'), array_merge($payload, [
            'label' => '',
        ]))->assertSessionHasErrors('label');

        $this->delete(route('admin.site-links.destroy', $link->id))
            ->assertRedirect(route('admin.site-links.index'));

        $this->assertDatabaseMissing('site_links', ['id' => $link->id]);
        $this->get('/')->assertOk()->assertDontSee('Portal Uji Diperbarui');
    }

    public function test_admin_can_manage_partners_including_logo_cascade_delete_and_public_pages(): void
    {
        $this->actingAs($this->admin);

        $payload = [
            'name' => 'PT Uji Kemitraan',
            'slug' => 'pt-uji-kemitraan',
            'sector' => 'Teknologi Informasi',
            'cooperation_type' => 'MoU',
            'description' => 'Deskripsi mitra industri uji kemitraan.',
            'website' => 'https://mitra-uji.example.com',
            'email' => 'mitra@mitra-uji.example.com',
            'phone' => '021-5559999',
            'is_active' => '1',
        ];

        $this->post(route('admin.partners.store'), $payload + ['logo' => $this->png('logo.png')])
            ->assertRedirect(route('admin.partners.index'))
            ->assertSessionHasNoErrors();

        $partner = Partner::where('slug', 'pt-uji-kemitraan')->firstOrFail();
        $firstLogo = $partner->logo;
        $this->assertNotNull($firstLogo);
        Storage::disk('public')->assertExists($firstLogo);

        $this->get('/mitra')
            ->assertOk()
            ->assertSee('PT Uji Kemitraan');

        $this->get('/mitra/pt-uji-kemitraan')
            ->assertOk()
            ->assertSee('PT Uji Kemitraan')
            ->assertSee('Deskripsi mitra industri uji kemitraan.')
            ->assertSee('mitra@mitra-uji.example.com')
            ->assertSee('https://mitra-uji.example.com');

        $this->get('/admin/partners?q=Kemitraan')
            ->assertOk()
            ->assertSee('PT Uji Kemitraan');

        // Update dengan slug sendiri dan ganti logo: logo lama dihapus.
        $this->put(route('admin.partners.update', $partner->id), array_merge($payload, [
            'name' => 'PT Uji Kemitraan Baru',
            'logo' => $this->png('logo-baru.png'),
        ]))->assertRedirect(route('admin.partners.index'))
            ->assertSessionHasNoErrors();

        $partner->refresh();
        $secondLogo = $partner->logo;
        $this->assertSame('PT Uji Kemitraan Baru', $partner->name);
        $this->assertSame('pt-uji-kemitraan', $partner->slug);
        $this->assertNotSame($firstLogo, $secondLogo);
        Storage::disk('public')->assertMissing($firstLogo);
        Storage::disk('public')->assertExists($secondLogo);

        $this->get('/mitra/pt-uji-kemitraan')
            ->assertOk()
            ->assertSee('PT Uji Kemitraan Baru');

        // Update tanpa logo tetap mempertahankan logo; remove_logo menghapusnya.
        $this->put(route('admin.partners.update', $partner->id), $payload + ['name' => 'PT Uji Kemitraan Baru'])
            ->assertRedirect(route('admin.partners.index'));

        $this->assertSame($secondLogo, $partner->fresh()->logo);

        $this->put(route('admin.partners.update', $partner->id), array_merge($payload, [
            'name' => 'PT Uji Kemitraan Baru',
            'remove_logo' => '1',
        ]))->assertRedirect(route('admin.partners.index'));

        $partner->refresh();
        $this->assertNull($partner->logo);
        Storage::disk('public')->assertMissing($secondLogo);

        // Validasi: nama wajib, gambar valid, slug unik (create dan update).
        $this->post(route('admin.partners.store'), array_merge($payload, [
            'name' => '',
            'slug' => 'mitra-tanpa-nama',
        ]))->assertSessionHasErrors('name');

        $this->post(route('admin.partners.store'), array_merge($payload, [
            'name' => 'Mitra Logo Salah',
            'slug' => 'mitra-logo-salah',
            'logo' => $this->pdf(),
        ]))->assertSessionHasErrors('logo');

        $other = Partner::factory()->create(['slug' => 'mitra-lain']);

        $this->post(route('admin.partners.store'), array_merge($payload, [
            'name' => 'Mitra Duplikat',
            'slug' => $other->slug,
        ]))->assertSessionHasErrors('slug');

        $this->put(route('admin.partners.update', $partner->id), array_merge($payload, [
            'name' => 'PT Uji Kemitraan Baru',
            'slug' => $other->slug,
        ]))->assertSessionHasErrors('slug');

        // Upload logo lagi, buat lowongan terkait, lalu hapus mitra:
        // logo terhapus dan lowongan ikut terhapus (cascade).
        $this->put(route('admin.partners.update', $partner->id), array_merge($payload, [
            'name' => 'PT Uji Kemitraan Baru',
            'logo' => $this->png('logo-hapus.png'),
        ]))->assertRedirect(route('admin.partners.index'));

        $logoToDelete = $partner->fresh()->logo;
        $this->assertNotNull($logoToDelete);
        Storage::disk('public')->assertExists($logoToDelete);

        $internship = Internship::factory()->create(['partner_id' => $partner->id]);

        $this->delete(route('admin.partners.destroy', $partner->id))
            ->assertRedirect(route('admin.partners.index'));

        $this->assertDatabaseMissing('partners', ['id' => $partner->id]);
        $this->assertDatabaseMissing('internships', ['id' => $internship->id]);
        Storage::disk('public')->assertMissing($logoToDelete);
        $this->get('/mitra/pt-uji-kemitraan')->assertNotFound();
        $this->get('/mitra')->assertOk()->assertDontSee('PT Uji Kemitraan Baru');
    }

    public function test_admin_can_manage_posts_including_image_publication_and_search(): void
    {
        $this->actingAs($this->admin);

        $this->post(route('admin.posts.store'), [
            'title' => 'Berita Lain Tanpa Kata Kunci',
            'slug' => 'berita-lain-tanpa-kata-kunci',
            'type' => Post::TYPE_BERITA,
            'excerpt' => 'Ringkasan berita lain.',
            'body' => 'Isi berita lain yang tidak memuat kata kunci.',
            'published_at' => now()->subHour()->format('Y-m-d H:i:s'),
            'is_published' => '1',
        ])->assertRedirect(route('admin.posts.index'))->assertSessionHasNoErrors();

        $payload = [
            'title' => 'Berita KataKunciUnik Kampus',
            'slug' => 'berita-katakunci-unik-kampus',
            'type' => Post::TYPE_BERITA,
            'excerpt' => 'Ringkasan berita kata kunci unik.',
            'body' => "Paragraf pertama berita kata kunci unik.\n\nParagraf kedua berita.",
            'published_at' => now()->format('Y-m-d H:i:s'),
            'is_published' => '1',
        ];

        $this->post(route('admin.posts.store'), $payload + ['image' => $this->png('berita.png')])
            ->assertRedirect(route('admin.posts.index'))
            ->assertSessionHasNoErrors();

        $post = Post::where('slug', 'berita-katakunci-unik-kampus')->firstOrFail();
        $firstImage = $post->image;
        $this->assertSame($this->admin->id, $post->user_id);
        $this->assertNotNull($firstImage);
        Storage::disk('public')->assertExists($firstImage);

        $this->get('/berita')
            ->assertOk()
            ->assertSee('Berita KataKunciUnik Kampus');

        $this->get('/berita/berita-katakunci-unik-kampus')
            ->assertOk()
            ->assertSee('Berita KataKunciUnik Kampus')
            ->assertSee('Paragraf pertama berita kata kunci unik.')
            ->assertSee('Admin Uji');

        $this->get('/admin/posts?q=KataKunciUnik')
            ->assertOk()
            ->assertSee('Berita KataKunciUnik Kampus');

        $this->get('/berita?q=KataKunciUnik')
            ->assertOk()
            ->assertSee('Berita KataKunciUnik Kampus')
            ->assertDontSee('Berita Lain Tanpa Kata Kunci');

        $this->get('/pengumuman?q=KataKunciUnik')
            ->assertOk()
            ->assertSee('Pengumuman Tidak Ditemukan');

        // Ubah menjadi pengumuman dengan slug yang sama (boleh, milik sendiri).
        $this->put(route('admin.posts.update', $post->id), array_merge($payload, [
            'title' => 'Pengumuman KataKunciUnik Diperbarui',
            'type' => Post::TYPE_PENGUMUMAN,
        ]))->assertRedirect(route('admin.posts.index'))
            ->assertSessionHasNoErrors();

        $post->refresh();
        $this->assertSame('Pengumuman KataKunciUnik Diperbarui', $post->title);
        $this->assertSame(Post::TYPE_PENGUMUMAN, $post->type);
        $this->assertSame('berita-katakunci-unik-kampus', $post->slug);
        $this->assertSame($firstImage, $post->image);

        $this->get('/berita/berita-katakunci-unik-kampus')->assertNotFound();
        $this->get('/pengumuman/berita-katakunci-unik-kampus')
            ->assertOk()
            ->assertSee('Pengumuman KataKunciUnik Diperbarui');
        $this->get('/pengumuman')->assertOk()->assertSee('Pengumuman KataKunciUnik Diperbarui');

        // Ganti gambar lalu hapus gambar.
        $this->put(route('admin.posts.update', $post->id), array_merge($payload, [
            'title' => 'Pengumuman KataKunciUnik Diperbarui',
            'type' => Post::TYPE_PENGUMUMAN,
            'image' => $this->png('berita-baru.png'),
        ]))->assertRedirect(route('admin.posts.index'));

        $secondImage = $post->fresh()->image;
        $this->assertNotSame($firstImage, $secondImage);
        Storage::disk('public')->assertMissing($firstImage);
        Storage::disk('public')->assertExists($secondImage);

        $this->put(route('admin.posts.update', $post->id), array_merge($payload, [
            'title' => 'Pengumuman KataKunciUnik Diperbarui',
            'type' => Post::TYPE_PENGUMUMAN,
            'remove_image' => '1',
        ]))->assertRedirect(route('admin.posts.index'));

        $post->refresh();
        $this->assertNull($post->image);
        Storage::disk('public')->assertMissing($secondImage);

        // Draf / tidak terpublikasi tidak tampil di halaman publik.
        $this->put(route('admin.posts.update', $post->id), array_merge($payload, [
            'title' => 'Pengumuman KataKunciUnik Diperbarui',
            'type' => Post::TYPE_PENGUMUMAN,
            'is_published' => '0',
        ]))->assertRedirect(route('admin.posts.index'));

        $this->get('/pengumuman/berita-katakunci-unik-kampus')->assertNotFound();
        $this->get('/pengumuman')->assertOk()->assertDontSee('Pengumuman KataKunciUnik Diperbarui');

        // Validasi slug unik, tipe, isi, dan gambar.
        $other = Post::factory()->create(['user_id' => $this->admin->id, 'slug' => 'postingan-lain']);

        $this->post(route('admin.posts.store'), array_merge($payload, [
            'title' => 'Postingan Duplikat',
            'slug' => $other->slug,
        ]))->assertSessionHasErrors('slug');

        $this->post(route('admin.posts.store'), array_merge($payload, [
            'title' => 'Postingan Tipe Salah',
            'slug' => 'postingan-tipe-salah',
            'type' => 'artikel',
            'body' => '',
        ]))->assertSessionHasErrors(['type', 'body']);

        $this->post(route('admin.posts.store'), array_merge($payload, [
            'title' => 'Postingan Gambar Salah',
            'slug' => 'postingan-gambar-salah',
            'image' => $this->pdf(),
        ]))->assertSessionHasErrors('image');

        // Publikasikan lagi dengan gambar, lalu hapus: file gambar ikut dihapus.
        $this->put(route('admin.posts.update', $post->id), array_merge($payload, [
            'title' => 'Pengumuman KataKunciUnik Diperbarui',
            'type' => Post::TYPE_PENGUMUMAN,
            'image' => $this->png('berita-hapus.png'),
        ]))->assertRedirect(route('admin.posts.index'));

        $imageToDelete = $post->fresh()->image;
        $this->assertNotNull($imageToDelete);
        Storage::disk('public')->assertExists($imageToDelete);

        $this->delete(route('admin.posts.destroy', $post->id))
            ->assertRedirect(route('admin.posts.index'));

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        Storage::disk('public')->assertMissing($imageToDelete);
        $this->get('/pengumuman/berita-katakunci-unik-kampus')->assertNotFound();
    }

    public function test_admin_can_manage_internships_and_public_visibility(): void
    {
        $this->actingAs($this->admin);

        $partner = Partner::factory()->create([
            'name' => 'PT Mitra Uji Magang',
            'slug' => 'pt-mitra-uji-magang',
            'is_active' => true,
        ]);

        $otherPartner = Partner::factory()->create([
            'name' => 'PT Mitra Lain Magang',
            'slug' => 'pt-mitra-lain-magang',
            'is_active' => true,
        ]);

        Internship::factory()->create([
            'partner_id' => $otherPartner->id,
            'title' => 'Lowongan Pembanding Lain',
            'slug' => 'lowongan-pembanding-lain',
        ]);

        $payload = [
            'partner_id' => $partner->id,
            'title' => 'Quality Assurance Intern Uji',
            'slug' => 'quality-assurance-intern-uji',
            'description' => 'Deskripsi lowongan magang quality assurance uji.',
            'requirements' => "Baris syarat pertama.\nBaris syarat kedua.",
            'location' => 'Bandung',
            'work_mode' => Internship::WORK_MODE_REMOTE,
            'duration' => '6 Bulan',
            'deadline' => '2027-03-15',
            'apply_url' => 'https://karier.mitra-uji.example.com/qa',
            'apply_email' => 'hr@mitra-uji.example.com',
            'status' => Internship::STATUS_OPEN,
            'is_published' => '1',
        ];

        $this->post(route('admin.internships.store'), $payload)
            ->assertRedirect(route('admin.internships.index'))
            ->assertSessionHasNoErrors();

        $internship = Internship::where('slug', 'quality-assurance-intern-uji')->firstOrFail();
        $this->assertSame($partner->id, $internship->partner_id);
        $this->assertSame('2027-03-15', $internship->deadline->toDateString());

        $this->get('/magang')
            ->assertOk()
            ->assertSee('Quality Assurance Intern Uji');

        $this->get('/magang/quality-assurance-intern-uji')
            ->assertOk()
            ->assertSee('Quality Assurance Intern Uji')
            ->assertSee('Deskripsi lowongan magang quality assurance uji.')
            ->assertSee('Baris syarat pertama.')
            ->assertSee('Baris syarat kedua.')
            ->assertSee('https://karier.mitra-uji.example.com/qa')
            ->assertSee('PT Mitra Uji Magang')
            ->assertSee('Remote');

        $this->get('/admin/internships?q=Quality+Assurance')
            ->assertOk()
            ->assertSee('Quality Assurance Intern Uji');

        $this->get('/admin/internships?q=Mitra+Uji+Magang')
            ->assertOk()
            ->assertSee('Quality Assurance Intern Uji')
            ->assertDontSee('Lowongan Pembanding Lain');

        // Update dengan slug sendiri dan mode kerja berbeda.
        $this->put(route('admin.internships.update', $internship->id), array_merge($payload, [
            'title' => 'Quality Assurance Intern Diperbarui',
            'work_mode' => Internship::WORK_MODE_HYBRID,
        ]))->assertRedirect(route('admin.internships.index'))
            ->assertSessionHasNoErrors();

        $internship->refresh();
        $this->assertSame('Quality Assurance Intern Diperbarui', $internship->title);
        $this->assertSame(Internship::WORK_MODE_HYBRID, $internship->work_mode);
        $this->assertSame('quality-assurance-intern-uji', $internship->slug);

        $this->get('/magang/quality-assurance-intern-uji')
            ->assertOk()
            ->assertSee('Quality Assurance Intern Diperbarui')
            ->assertSee('Hybrid');

        // Tidak dipublikasikan: hilang dari daftar dan detail 404.
        $this->put(route('admin.internships.update', $internship->id), array_merge($payload, [
            'title' => 'Quality Assurance Intern Diperbarui',
            'work_mode' => Internship::WORK_MODE_HYBRID,
            'is_published' => '0',
        ]))->assertRedirect(route('admin.internships.index'));

        $this->get('/magang')->assertOk()->assertDontSee('Quality Assurance Intern Diperbarui');
        $this->get('/magang/quality-assurance-intern-uji')->assertNotFound();

        // Status ditutup tetapi terpublikasi: tampil di filter ditutup dengan tombol nonaktif.
        $this->put(route('admin.internships.update', $internship->id), array_merge($payload, [
            'title' => 'Quality Assurance Intern Diperbarui',
            'work_mode' => Internship::WORK_MODE_HYBRID,
            'status' => Internship::STATUS_CLOSED,
            'is_published' => '1',
        ]))->assertRedirect(route('admin.internships.index'));

        $this->get('/magang')->assertOk()->assertDontSee('Quality Assurance Intern Diperbarui');
        $this->get('/magang?status=closed')
            ->assertOk()
            ->assertSee('Quality Assurance Intern Diperbarui');

        $this->get('/magang/quality-assurance-intern-uji')
            ->assertOk()
            ->assertSee('Quality Assurance Intern Diperbarui')
            ->assertSee('Ditutup')
            ->assertSee('Pendaftaran lowongan ini telah ditutup.')
            ->assertDontSee('https://karier.mitra-uji.example.com/qa', false);

        // Validasi server: mitra, mode kerja, status, tenggat, dan slug unik.
        $this->post(route('admin.internships.store'), array_merge($payload, [
            'title' => 'Lowongan Duplikat',
            'slug' => 'lowongan-pembanding-lain',
        ]))->assertSessionHasErrors('slug');

        $this->post(route('admin.internships.store'), array_merge($payload, [
            'partner_id' => 999999,
            'title' => 'Lowongan Tidak Valid',
            'slug' => 'lowongan-tidak-valid',
            'work_mode' => 'space',
            'status' => 'invalid',
            'deadline' => 'bukan-tanggal',
        ]))->assertSessionHasErrors(['partner_id', 'work_mode', 'status', 'deadline']);

        $this->post(route('admin.internships.store'), array_merge($payload, [
            'title' => '',
            'description' => '',
            'slug' => 'lowongan-tanpa-judul',
        ]))->assertSessionHasErrors(['title', 'description']);

        $this->delete(route('admin.internships.destroy', $internship->id))
            ->assertRedirect(route('admin.internships.index'));

        $this->assertDatabaseMissing('internships', ['id' => $internship->id]);
        $this->get('/magang/quality-assurance-intern-uji')->assertNotFound();
    }

    public function test_admin_can_manage_users_password_email_and_delete_rules(): void
    {
        $this->actingAs($this->admin);

        $email = 'editor.uji@example.com';

        $this->post(route('admin.users.store'), [
            'name' => 'Editor Uji',
            'email' => $email,
            'role' => User::ROLE_EDITOR,
            'password' => 'rahasia123',
        ])->assertRedirect(route('admin.users.index'))
            ->assertSessionHasNoErrors();

        $user = User::where('email', $email)->firstOrFail();
        $this->assertSame(User::ROLE_EDITOR, $user->role);
        $this->assertNotNull($user->email_verified_at);
        $this->assertTrue(Hash::check('rahasia123', $user->password));

        $this->get('/admin/users')
            ->assertOk()
            ->assertSee('Editor Uji')
            ->assertSee($email);

        $this->get('/admin/users?q=editor.uji')
            ->assertOk()
            ->assertSee('Editor Uji');

        // Update dengan email sendiri dan password kosong: password tidak berubah.
        $this->put(route('admin.users.update', $user->id), [
            'name' => 'Editor Uji Diperbarui',
            'email' => $email,
            'role' => User::ROLE_EDITOR,
            'password' => '',
        ])->assertRedirect(route('admin.users.index'))
            ->assertSessionHasNoErrors();

        $user->refresh();
        $this->assertSame('Editor Uji Diperbarui', $user->name);
        $this->assertTrue(Hash::check('rahasia123', $user->password));

        // Password baru di-hash dan dapat digunakan untuk login.
        $this->put(route('admin.users.update', $user->id), [
            'name' => 'Editor Uji Diperbarui',
            'email' => $email,
            'role' => User::ROLE_ADMIN,
            'password' => 'sandibaru123',
        ])->assertRedirect(route('admin.users.index'))
            ->assertSessionHasNoErrors();

        $user->refresh();
        $this->assertSame(User::ROLE_ADMIN, $user->role);
        $this->assertTrue(Hash::check('sandibaru123', $user->password));
        $this->assertFalse(Hash::check('rahasia123', $user->password));

        // Validasi.
        $this->post(route('admin.users.store'), [
            'name' => 'Duplikat Email',
            'email' => $email,
            'role' => User::ROLE_EDITOR,
            'password' => 'rahasia123',
        ])->assertSessionHasErrors('email');

        $this->post(route('admin.users.store'), [
            'name' => 'Tanpa Password',
            'email' => 'tanpa.password@example.com',
            'role' => User::ROLE_EDITOR,
        ])->assertSessionHasErrors('password');

        $this->post(route('admin.users.store'), [
            'name' => 'Password Pendek',
            'email' => 'password.pendek@example.com',
            'role' => 'superadmin',
            'password' => '123',
        ])->assertSessionHasErrors(['password', 'role']);

        $other = User::factory()->create(['email' => 'pengguna.lain@example.com']);

        $this->put(route('admin.users.update', $user->id), [
            'name' => 'Editor Uji Diperbarui',
            'email' => $other->email,
            'role' => User::ROLE_ADMIN,
            'password' => '',
        ])->assertSessionHasErrors('email');

        $this->assertSame($email, $user->fresh()->email);

        // Admin tidak dapat menghapus akun sendiri.
        $this->delete(route('admin.users.destroy', $this->admin->id))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error', 'Anda tidak dapat menghapus akun sendiri.');

        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);

        $this->delete(route('admin.users.destroy', $user->id))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('status', 'Pengguna berhasil dihapus.');

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_editor_is_forbidden_from_admin_only_modules_and_can_manage_content_modules(): void
    {
        $editor = User::factory()->editor()->create(['name' => 'Editor Konten']);

        $this->actingAs($editor);

        $adminOnlyPaths = [
            '/admin/users',
            '/admin/users/create',
            '/admin/pages',
            '/admin/pages/create',
            '/admin/study-programs',
            '/admin/study-programs/create',
            '/admin/facilities',
            '/admin/facilities/create',
            '/admin/hero-slides',
            '/admin/hero-slides/create',
            '/admin/testimonials',
            '/admin/testimonials/create',
            '/admin/site-links',
            '/admin/site-links/create',
        ];

        foreach ($adminOnlyPaths as $path) {
            $this->get($path)->assertForbidden();
        }

        $adminOnlyPosts = [
            route('admin.users.store'),
            route('admin.pages.store'),
            route('admin.study-programs.store'),
            route('admin.facilities.store'),
            route('admin.hero-slides.store'),
            route('admin.testimonials.store'),
            route('admin.site-links.store'),
        ];

        foreach ($adminOnlyPosts as $url) {
            $this->post($url, [])->assertForbidden();
        }

        $this->assertDatabaseCount('users', 2);
        $this->assertDatabaseCount('partners', 0);

        // Editor boleh mengelola berita/pengumuman, mitra, dan lowongan magang.
        $this->post(route('admin.partners.store'), [
            'name' => 'PT Mitra Editor',
            'slug' => 'pt-mitra-editor',
            'sector' => 'Logistik',
            'cooperation_type' => 'MoA',
            'description' => 'Mitra yang ditambahkan oleh editor.',
            'is_active' => '1',
        ])->assertRedirect(route('admin.partners.index'))
            ->assertSessionHasNoErrors();

        $partner = Partner::where('slug', 'pt-mitra-editor')->firstOrFail();

        $this->put(route('admin.partners.update', $partner->id), [
            'name' => 'PT Mitra Editor Diperbarui',
            'slug' => 'pt-mitra-editor',
            'sector' => 'Logistik',
            'cooperation_type' => 'MoA',
            'description' => 'Mitra yang diperbarui oleh editor.',
            'is_active' => '1',
        ])->assertRedirect(route('admin.partners.index'))
            ->assertSessionHasNoErrors();

        $this->assertSame('PT Mitra Editor Diperbarui', $partner->fresh()->name);

        $this->post(route('admin.posts.store'), [
            'title' => 'Pengumuman Editor',
            'slug' => 'pengumuman-editor',
            'type' => Post::TYPE_PENGUMUMAN,
            'excerpt' => 'Ringkasan pengumuman editor.',
            'body' => 'Isi pengumuman yang dibuat oleh editor.',
            'published_at' => now()->format('Y-m-d H:i:s'),
            'is_published' => '1',
        ])->assertRedirect(route('admin.posts.index'))
            ->assertSessionHasNoErrors();

        $post = Post::where('slug', 'pengumuman-editor')->firstOrFail();
        $this->assertSame($editor->id, $post->user_id);

        $this->put(route('admin.posts.update', $post->id), [
            'title' => 'Pengumuman Editor Diperbarui',
            'slug' => 'pengumuman-editor',
            'type' => Post::TYPE_PENGUMUMAN,
            'excerpt' => 'Ringkasan pengumuman editor.',
            'body' => 'Isi pengumuman yang diperbarui oleh editor.',
            'published_at' => now()->format('Y-m-d H:i:s'),
            'is_published' => '1',
        ])->assertRedirect(route('admin.posts.index'))
            ->assertSessionHasNoErrors();

        $this->post(route('admin.internships.store'), [
            'partner_id' => $partner->id,
            'title' => 'Magang Editor',
            'slug' => 'magang-editor',
            'description' => 'Lowongan magang yang dibuat oleh editor.',
            'requirements' => 'Syarat pertama.',
            'location' => 'Jakarta',
            'work_mode' => Internship::WORK_MODE_ONSITE,
            'duration' => '6 Bulan',
            'deadline' => '2027-04-01',
            'apply_url' => 'https://karier.mitra-editor.example.com/magang',
            'apply_email' => 'hr@mitra-editor.example.com',
            'status' => Internship::STATUS_OPEN,
            'is_published' => '1',
        ])->assertRedirect(route('admin.internships.index'))
            ->assertSessionHasNoErrors();

        $internship = Internship::where('slug', 'magang-editor')->firstOrFail();

        $this->put(route('admin.internships.update', $internship->id), [
            'partner_id' => $partner->id,
            'title' => 'Magang Editor Diperbarui',
            'slug' => 'magang-editor',
            'description' => 'Lowongan magang yang diperbarui oleh editor.',
            'requirements' => 'Syarat pertama.',
            'location' => 'Jakarta',
            'work_mode' => Internship::WORK_MODE_HYBRID,
            'duration' => '6 Bulan',
            'deadline' => '2027-04-01',
            'apply_url' => 'https://karier.mitra-editor.example.com/magang',
            'apply_email' => 'hr@mitra-editor.example.com',
            'status' => Internship::STATUS_OPEN,
            'is_published' => '1',
        ])->assertRedirect(route('admin.internships.index'))
            ->assertSessionHasNoErrors();

        $this->assertSame('Magang Editor Diperbarui', $internship->fresh()->title);

        // Editor juga boleh menghapus data di modul konten.
        $this->delete(route('admin.internships.destroy', $internship->id))
            ->assertRedirect(route('admin.internships.index'));

        $this->assertDatabaseMissing('internships', ['id' => $internship->id]);
    }
}
