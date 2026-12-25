<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\CreatesFakeImageUploads;
use Tests\TestCase;

class ContentModuleManagementTest extends TestCase
{
    use CreatesFakeImageUploads;
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        config(['filesystems.upload_disk' => 'public']);

        $this->admin = User::factory()->admin()->create();

        Page::query()->create([
            'slug' => 'profil',
            'title' => 'Profil Politeknik Pertanian Nusantara',
            'subtitle' => 'Tentang Institusi',
            'content' => 'Isi profil awal institusi.',
            'meta' => [
                'eyebrow' => 'Tentang Institusi',
                'description' => 'Isi profil awal institusi.',
            ],
        ]);

        Page::query()->create([
            'slug' => 'sambutan-direktur',
            'title' => 'Sambutan Direktur',
            'subtitle' => 'Sambutan Direktur',
            'content' => 'Isi sambutan lama direktur.',
            'meta' => [
                'eyebrow' => 'Sambutan Direktur',
                'name' => 'Dr. Lama',
                'role' => 'Direktur Politeknik Pertanian Nusantara',
            ],
        ]);

        Page::query()->create([
            'slug' => 'visi-misi',
            'title' => 'Visi & Misi',
            'subtitle' => 'Visi & Misi',
            'content' => 'Isi visi misi lama.',
            'meta' => [
                'vision_label' => 'Visi',
                'vision_title' => 'Visi Lama Institusi',
                'vision_description' => 'Deskripsi visi lama.',
                'mission_label' => 'Misi',
                'mission_title' => 'Misi Lama Institusi',
                'missions' => ['Misi lama pertama'],
            ],
        ]);
    }

    public function test_admin_dapat_mengelola_hero_slide_dan_perubahannya_tampil_di_beranda(): void
    {
        $this->actingAs($this->admin)->post('/admin/hero-slides', [
            'eyebrow' => 'Portal Resmi Kampus',
            'title' => 'Tani Muda Berdaya Saing Global',
            'description' => 'Deskripsi slide utama yang baru.',
            'image' => $this->fakeImageUpload('slide.png'),
            'image_alt' => 'Mahasiswa praktik di greenhouse',
            'primary_cta_label' => 'Jelajahi Produk',
            'primary_cta_url' => '/produk',
            'secondary_cta_label' => 'Profil Kampus',
            'secondary_cta_url' => '/profil',
            'sort_order' => 0,
            'is_active' => '1',
        ])->assertRedirect(route('admin.hero-slides.index'))
            ->assertSessionHas('status', 'Hero slide berhasil disimpan.');

        $slide = HeroSlide::query()->where('title', 'Tani Muda Berdaya Saing Global')->firstOrFail();

        $this->assertTrue($slide->is_active);
        $this->assertStringStartsWith('hero-slides/', $slide->image);
        Storage::disk('public')->assertExists($slide->image);

        $this->get('/')
            ->assertOk()
            ->assertSee('Tani Muda Berdaya Saing Global')
            ->assertSee('Deskripsi slide utama yang baru.');

        // Nonaktifkan slide lewat form edit (tanpa mengunggah ulang gambar).
        $this->actingAs($this->admin)->put(route('admin.hero-slides.update', $slide), [
            'eyebrow' => 'Portal Resmi Kampus',
            'title' => 'Tani Muda Berdaya Saing Global',
            'description' => 'Deskripsi slide utama yang baru.',
            'image_alt' => 'Mahasiswa praktik di greenhouse',
            'sort_order' => 1,
            'is_active' => '0',
        ])->assertRedirect(route('admin.hero-slides.index'))
            ->assertSessionHas('status', 'Hero slide berhasil diperbarui.');

        $slide->refresh();
        $this->assertFalse($slide->is_active);
        $this->assertSame(1, $slide->sort_order);

        // Karena tidak ada slide aktif, beranda memakai slide cadangan, bukan slide nonaktif.
        $this->get('/')->assertOk()->assertDontSee('Tani Muda Berdaya Saing Global');

        $this->actingAs($this->admin)->delete(route('admin.hero-slides.destroy', $slide))
            ->assertRedirect(route('admin.hero-slides.index'));
        $this->assertDatabaseMissing('hero_slides', ['id' => $slide->id]);
        Storage::disk('public')->assertMissing($slide->image);

        // Pencarian hero slide di area admin.
        HeroSlide::factory()->create(['title' => 'Panen Raya Hortikultura']);
        $this->actingAs($this->admin)
            ->get('/admin/hero-slides?q=hortikultura')
            ->assertOk()
            ->assertSee('Panen Raya Hortikultura');
    }

    public function test_admin_dapat_memperbarui_sambutan_dan_visi_misi_yang_tampil_di_publik(): void
    {
        // Sambutan Direktur.
        $this->actingAs($this->admin)->put('/admin/sambutan', [
            'title' => 'Sambutan Direktur Baru 2026',
            'eyebrow' => 'Pesan Direktur',
            'content' => "Paragraf sambutan pertama yang baru.\n\nParagraf sambutan kedua yang baru.",
            'name' => 'Dr. Sari Wulandari',
            'role' => 'Direktur Politeknik Pertanian Nusantara',
            'image_alt' => 'Foto Dr. Sari Wulandari',
        ])->assertRedirect(route('admin.sambutan.edit'))
            ->assertSessionHas('status', 'Sambutan direktur berhasil diperbarui.');

        $sambutan = Page::query()->where('slug', 'sambutan-direktur')->firstOrFail();
        $this->assertSame('Dr. Sari Wulandari', $sambutan->meta['name']);
        $this->assertSame('Pesan Direktur', $sambutan->meta['eyebrow']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Sambutan Direktur Baru 2026')
            ->assertSee('Paragraf sambutan pertama yang baru.')
            ->assertSee('Dr. Sari Wulandari')
            ->assertDontSee('Dr. Lama');

        // Validasi field wajib sambutan.
        $this->actingAs($this->admin)->put('/admin/sambutan', [
            'title' => '',
            'content' => '',
            'name' => '',
            'role' => '',
        ])->assertSessionHasErrors([
            'title' => 'Judul wajib diisi.',
            'content' => 'Isi sambutan wajib diisi.',
            'name' => 'Nama direktur wajib diisi.',
            'role' => 'Jabatan direktur wajib diisi.',
        ]);

        // Visi & Misi.
        $this->actingAs($this->admin)->put('/admin/visi-misi', [
            'title' => 'Visi & Misi Institusi',
            'vision_label' => 'Visi Institusi',
            'vision_title' => 'Visi Institusi 2045 Terdepan',
            'vision_description' => 'Menjadi kampus vokasi agrikultur terdepan di Asia Tenggara.',
            'mission_label' => 'Misi Institusi',
            'mission_title' => 'Lima Pilar Pengabdian Baru',
            'missions' => "Poin misi pertama\nPoin misi kedua\n\nPoin misi ketiga",
        ])->assertRedirect(route('admin.visi-misi.edit'))
            ->assertSessionHas('status', 'Visi & misi berhasil diperbarui.');

        $visiMisi = Page::query()->where('slug', 'visi-misi')->firstOrFail();
        $this->assertSame([
            'Poin misi pertama',
            'Poin misi kedua',
            'Poin misi ketiga',
        ], $visiMisi->meta['missions']);
        $this->assertSame('Visi Institusi 2045 Terdepan', $visiMisi->meta['vision_title']);

        $this->get('/profil')
            ->assertOk()
            ->assertSee('Visi Institusi 2045 Terdepan')
            ->assertSee('Menjadi kampus vokasi agrikultur terdepan di Asia Tenggara.')
            ->assertSee('Lima Pilar Pengabdian Baru')
            ->assertSee('Poin misi pertama')
            ->assertSee('Poin misi kedua')
            ->assertSee('Poin misi ketiga')
            ->assertDontSee('Visi Lama Institusi');

        // Misi tidak boleh kosong.
        $this->actingAs($this->admin)->put('/admin/visi-misi', [
            'title' => 'Visi & Misi Institusi',
            'vision_title' => 'Visi Institusi 2045 Terdepan',
            'vision_description' => 'Deskripsi visi.',
            'missions' => "   \n  ",
        ])->assertSessionHasErrors(['missions' => 'Misi wajib diisi minimal satu poin.']);
    }

    public function test_admin_dapat_mengelola_halaman_dan_halaman_sistem_tidak_dapat_dihapus(): void
    {
        // Tambah halaman kustom.
        $this->actingAs($this->admin)->post('/admin/pages', [
            'title' => 'Panduan Akademik Mahasiswa Baru',
            'subtitle' => 'Panduan Akademik',
            'content' => 'Isi panduan akademik mahasiswa baru.',
            'image_alt' => 'Ilustrasi panduan akademik',
        ])->assertRedirect(route('admin.pages.index'))
            ->assertSessionHas('status', 'Halaman berhasil disimpan.');

        $page = Page::query()->where('slug', 'panduan-akademik-mahasiswa-baru')->firstOrFail();
        $this->assertSame('Panduan Akademik Mahasiswa Baru', $page->title);
        $this->assertSame('Isi panduan akademik mahasiswa baru.', $page->content);

        $this->actingAs($this->admin)
            ->get('/admin/pages')
            ->assertOk()
            ->assertSee('Panduan Akademik Mahasiswa Baru')
            ->assertSee('Halaman Kustom');

        $this->actingAs($this->admin)
            ->get(route('admin.pages.edit', $page))
            ->assertOk()
            ->assertSee('Sunting Panduan Akademik Mahasiswa Baru')
            ->assertSee('Isi panduan akademik mahasiswa baru.');

        // Ubah halaman kustom: slug dipertahankan.
        $this->actingAs($this->admin)->put(route('admin.pages.update', $page), [
            'title' => 'Panduan Akademik Mahasiswa Terbaru',
            'subtitle' => 'Panduan Akademik',
            'content' => 'Isi panduan akademik yang sudah diperbarui.',
            'image_alt' => 'Ilustrasi panduan akademik',
        ])->assertRedirect(route('admin.pages.edit', $page))
            ->assertSessionHas('status', 'Halaman berhasil diperbarui.');

        $page->refresh();
        $this->assertSame('Panduan Akademik Mahasiswa Terbaru', $page->title);
        $this->assertSame('panduan-akademik-mahasiswa-baru', $page->slug);
        $this->assertSame('Isi panduan akademik yang sudah diperbarui.', $page->content);

        // Halaman sistem tidak dapat dihapus.
        $this->actingAs($this->admin)
            ->delete('/admin/pages/profil')
            ->assertRedirect(route('admin.pages.index'))
            ->assertSessionHas('error', 'Halaman sistem tidak dapat dihapus.');
        $this->assertDatabaseHas('pages', ['slug' => 'profil']);

        $this->actingAs($this->admin)
            ->delete('/admin/pages/sambutan-direktur')
            ->assertRedirect(route('admin.pages.index'))
            ->assertSessionHas('error', 'Halaman sistem tidak dapat dihapus.');
        $this->assertDatabaseHas('pages', ['slug' => 'sambutan-direktur']);

        // Halaman kustom dapat dihapus.
        $this->actingAs($this->admin)
            ->delete(route('admin.pages.destroy', $page))
            ->assertRedirect(route('admin.pages.index'))
            ->assertSessionHas('status', 'Halaman berhasil dihapus.');
        $this->assertDatabaseMissing('pages', ['id' => $page->id]);
    }

    public function test_admin_dapat_mengelola_program_studi_dan_perubahannya_tampil_di_publik(): void
    {
        $this->actingAs($this->admin)->post('/admin/study-programs', [
            'name' => 'Teknologi Pangan Terapan',
            'degree' => 'D4',
            'accreditation' => 'Unggul',
            'icon' => 'science',
            'summary' => 'Ringkasan program studi pangan terapan.',
            'description' => 'Deskripsi lengkap program studi pangan terapan.',
            'competencies' => "Analisis mutu pangan\nManajemen produksi pangan",
            'sort_order' => 2,
        ])->assertRedirect(route('admin.study-programs.index'))
            ->assertSessionHas('status', 'Program studi berhasil disimpan.');

        $program = StudyProgram::query()->where('slug', 'teknologi-pangan-terapan')->firstOrFail();
        $this->assertSame('D4', $program->degree);
        $this->assertSame(['Analisis mutu pangan', 'Manajemen produksi pangan'], $program->competencies);

        $this->get('/program-studi')
            ->assertOk()
            ->assertSee('Teknologi Pangan Terapan')
            ->assertSee('Deskripsi lengkap program studi pangan terapan.');

        $this->get('/')
            ->assertOk()
            ->assertSee('Teknologi Pangan Terapan')
            ->assertSee('Ringkasan program studi pangan terapan.');

        $this->actingAs($this->admin)->put(route('admin.study-programs.update', $program), [
            'name' => 'Teknologi Pengolahan Pangan',
            'degree' => 'D3',
            'accreditation' => 'Baik Sekali',
            'icon' => 'science',
            'summary' => 'Ringkasan program studi yang diperbarui.',
            'description' => 'Deskripsi program studi yang diperbarui.',
            'competencies' => "Satu kompetensi baru\nKompetensi kedua\nKompetensi ketiga",
            'sort_order' => 3,
        ])->assertRedirect(route('admin.study-programs.index'))
            ->assertSessionHas('status', 'Program studi berhasil diperbarui.');

        $program->refresh();
        $this->assertSame('Teknologi Pengolahan Pangan', $program->name);
        $this->assertSame('D3', $program->degree);
        $this->assertCount(3, $program->competencies);

        $this->get('/program-studi')
            ->assertOk()
            ->assertSee('Teknologi Pengolahan Pangan')
            ->assertSee('Deskripsi program studi yang diperbarui.')
            ->assertDontSee('Teknologi Pangan Terapan');

        // Pencarian program studi di area admin.
        $this->actingAs($this->admin)
            ->get('/admin/study-programs?q=pengolahan')
            ->assertOk()
            ->assertSee('Teknologi Pengolahan Pangan');

        $this->actingAs($this->admin)->delete(route('admin.study-programs.destroy', $program))
            ->assertRedirect(route('admin.study-programs.index'))
            ->assertSessionHas('status', 'Program studi berhasil dihapus.');
        $this->assertDatabaseMissing('study_programs', ['id' => $program->id]);
    }

    public function test_admin_dapat_mengelola_fasilitas_dan_perubahannya_tampil_di_publik(): void
    {
        $this->actingAs($this->admin)->post('/admin/facilities', [
            'name' => 'Rumah Kaca Riset Agrivoltaik',
            'icon' => 'science',
            'summary' => 'Rumah kaca riset energi surya.',
            'description' => 'Fasilitas riset pertanian presisi dengan panel surya.',
            'image' => $this->fakeImageUpload('fasilitas.png'),
            'specs' => "Luas 1.200 m2\nPanel surya 50 kWp\nSensor iklim otomatis",
            'sort_order' => 3,
        ])->assertRedirect(route('admin.facilities.index'))
            ->assertSessionHas('status', 'Fasilitas berhasil disimpan.');

        $facility = Facility::query()->where('slug', 'rumah-kaca-riset-agrivoltaik')->firstOrFail();
        $this->assertSame([
            'Luas 1.200 m2',
            'Panel surya 50 kWp',
            'Sensor iklim otomatis',
        ], $facility->specs);
        $this->assertStringStartsWith('facilities/', $facility->image);
        Storage::disk('public')->assertExists($facility->image);

        $this->get('/fasilitas')
            ->assertOk()
            ->assertSee('Rumah Kaca Riset Agrivoltaik')
            ->assertSee('Fasilitas riset pertanian presisi dengan panel surya.')
            ->assertSee('Panel surya 50 kWp');

        $this->get('/')
            ->assertOk()
            ->assertSee('Rumah Kaca Riset Agrivoltaik')
            ->assertSee('Rumah kaca riset energi surya.');

        $this->actingAs($this->admin)->put(route('admin.facilities.update', $facility), [
            'name' => 'Rumah Kaca Riset Agrivoltaik Terpadu',
            'icon' => 'science',
            'summary' => 'Rumah kaca riset energi surya terpadu.',
            'description' => 'Fasilitas riset pertanian presisi yang diperbarui.',
            'specs' => "Luas 1.500 m2\nPanel surya 75 kWp",
            'sort_order' => 1,
        ])->assertRedirect(route('admin.facilities.index'))
            ->assertSessionHas('status', 'Fasilitas berhasil diperbarui.');

        $facility->refresh();
        $this->assertSame('Rumah Kaca Riset Agrivoltaik Terpadu', $facility->name);
        $this->assertCount(2, $facility->specs);
        Storage::disk('public')->assertExists($facility->image);

        $this->get('/fasilitas')
            ->assertOk()
            ->assertSee('Rumah Kaca Riset Agrivoltaik Terpadu')
            ->assertSee('Fasilitas riset pertanian presisi yang diperbarui.')
            ->assertDontSee('Fasilitas riset pertanian presisi dengan panel surya.');

        $image = $facility->image;
        $this->actingAs($this->admin)->delete(route('admin.facilities.destroy', $facility))
            ->assertRedirect(route('admin.facilities.index'))
            ->assertSessionHas('status', 'Fasilitas berhasil dihapus.');
        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);
        Storage::disk('public')->assertMissing($image);
    }

    public function test_admin_dapat_mengelola_testimoni_dan_tautan_situs_yang_tampil_di_publik(): void
    {
        // Testimoni.
        $this->actingAs($this->admin)->post('/admin/testimonials', [
            'quote' => 'Kami sangat terbantu dengan pembelajaran berbasis proyek di kampus.',
            'name' => 'Ibu Ratna Kusuma',
            'role' => 'Orang Tua Mahasiswa',
            'sort_order' => 1,
        ])->assertRedirect(route('admin.testimonials.index'))
            ->assertSessionHas('status', 'Testimoni berhasil disimpan.');

        $testimonial = Testimonial::query()->where('name', 'Ibu Ratna Kusuma')->firstOrFail();

        $this->get('/')
            ->assertOk()
            ->assertSee('Kami sangat terbantu dengan pembelajaran berbasis proyek di kampus.')
            ->assertSee('Ibu Ratna Kusuma');

        $this->actingAs($this->admin)->put(route('admin.testimonials.update', $testimonial), [
            'quote' => 'Kutipan testimoni yang sudah diperbarui untuk beranda kampus.',
            'name' => 'Ibu Ratna Kusuma, S.Pd.',
            'role' => 'Orang Tua Mahasiswa D4',
            'sort_order' => 2,
        ])->assertRedirect(route('admin.testimonials.index'))
            ->assertSessionHas('status', 'Testimoni berhasil diperbarui.');

        $this->get('/')
            ->assertOk()
            ->assertSee('Kutipan testimoni yang sudah diperbarui untuk beranda kampus.')
            ->assertSee('Ibu Ratna Kusuma, S.Pd.');

        $this->actingAs($this->admin)->delete(route('admin.testimonials.destroy', $testimonial))
            ->assertRedirect(route('admin.testimonials.index'));
        $this->assertDatabaseMissing('testimonials', ['id' => $testimonial->id]);

        // Tautan situs (footer dinamis).
        $this->actingAs($this->admin)->post('/admin/site-links', [
            'group_name' => 'Layanan Akademik Baru',
            'label' => 'Portal Akademik Terpadu Baru',
            'url' => 'https://akademik.example.test/portal',
            'sort_order' => 1,
        ])->assertRedirect(route('admin.site-links.index'))
            ->assertSessionHas('status', 'Tautan berhasil disimpan.');

        $link = SiteLink::query()->where('label', 'Portal Akademik Terpadu Baru')->firstOrFail();

        $this->get('/')
            ->assertOk()
            ->assertSee('Layanan Akademik Baru')
            ->assertSee('Portal Akademik Terpadu Baru')
            ->assertSee('https://akademik.example.test/portal', false);

        $this->actingAs($this->admin)->put(route('admin.site-links.update', $link), [
            'group_name' => 'Layanan Akademik Baru',
            'label' => 'Portal Akademik Terpadu Diperbarui',
            'url' => 'https://akademik.example.test/baru',
            'sort_order' => 2,
        ])->assertRedirect(route('admin.site-links.index'))
            ->assertSessionHas('status', 'Tautan berhasil diperbarui.');

        $this->get('/')
            ->assertOk()
            ->assertSee('Portal Akademik Terpadu Diperbarui')
            ->assertSee('https://akademik.example.test/baru', false);

        $this->actingAs($this->admin)->delete(route('admin.site-links.destroy', $link))
            ->assertRedirect(route('admin.site-links.index'));
        $this->assertDatabaseMissing('site_links', ['id' => $link->id]);
    }
}
