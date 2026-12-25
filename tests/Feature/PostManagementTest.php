<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_dapat_membuat_berita_terbit_yang_tampil_di_publik(): void
    {
        $editor = User::factory()->editor()->create(['name' => 'Rina Editor']);

        $response = $this->actingAs($editor)->post('/admin/posts', [
            'type' => 'berita',
            'title' => 'Pelatihan Tani Digital untuk Mahasiswa Vokasi',
            'category' => 'Akademik',
            'excerpt' => 'Ringkasan pelatihan tani digital.',
            'body' => "Paragraf pertama pelatihan tani digital.\n\nParagraf kedua pelatihan tani digital.",
            'author_name' => '',
            'published_at' => today()->toDateString(),
            'status' => 'terbit',
        ]);

        $response->assertRedirect(route('admin.posts.index', ['type' => 'berita']));
        $response->assertSessionHas('status', 'Berita berhasil disimpan.');

        $post = Post::query()->where('title', 'Pelatihan Tani Digital untuk Mahasiswa Vokasi')->firstOrFail();

        $this->assertSame($editor->id, $post->user_id);
        $this->assertSame('berita', $post->type->value);
        $this->assertSame('pelatihan-tani-digital-untuk-mahasiswa-vokasi', $post->slug);
        $this->assertSame('Rina Editor', $post->author_name);
        $this->assertSame(today()->toDateString(), $post->published_at->toDateString());
        $this->assertSame('Terbit', $post->statusLabel());

        $this->get('/berita')
            ->assertOk()
            ->assertSee('Pelatihan Tani Digital untuk Mahasiswa Vokasi');

        $this->get('/berita/'.$post->slug)
            ->assertOk()
            ->assertSee('Pelatihan Tani Digital untuk Mahasiswa Vokasi')
            ->assertSee('Paragraf pertama pelatihan tani digital.')
            ->assertSee('Paragraf kedua pelatihan tani digital.')
            ->assertSee('Oleh Rina Editor');
    }

    public function test_editor_dapat_mengelola_pengumuman_draf_terbit_terjadwal_dan_menghapusnya(): void
    {
        $editor = User::factory()->editor()->create(['name' => 'Budi Editor']);

        // 1. Buat pengumuman berstatus draf.
        $this->actingAs($editor)->post('/admin/posts', [
            'type' => 'pengumuman',
            'title' => 'Pengumuman Ujian Tengah Semester Ganjil',
            'body' => 'Isi pengumuman ujian tengah semester.',
            'status' => 'draf',
        ])->assertRedirect(route('admin.posts.index', ['type' => 'pengumuman']))
            ->assertSessionHas('status', 'Pengumuman berhasil disimpan.');

        $post = Post::query()->where('title', 'Pengumuman Ujian Tengah Semester Ganjil')->firstOrFail();
        $this->assertSame('pengumuman', $post->type->value);
        $this->assertSame('Pengumuman', $post->category);
        $this->assertNull($post->published_at);
        $this->assertSame('Draf', $post->statusLabel());

        $this->get('/berita?jenis=pengumuman')
            ->assertOk()
            ->assertDontSee('Pengumuman Ujian Tengah Semester Ganjil');
        $this->get('/berita/'.$post->slug)->assertNotFound();

        // 2. Terbitkan lewat form edit.
        $this->actingAs($editor)
            ->get(route('admin.posts.edit', $post))
            ->assertOk()
            ->assertSee('Form Edit Pengumuman')
            ->assertSee('Pengumuman Ujian Tengah Semester Ganjil');

        $this->actingAs($editor)->put(route('admin.posts.update', $post), [
            'type' => 'pengumuman',
            'title' => 'Pengumuman Ujian Tengah Semester Ganjil',
            'body' => 'Isi pengumuman ujian tengah semester terbaru.',
            'status' => 'terbit',
            'published_at' => today()->toDateString(),
        ])->assertRedirect(route('admin.posts.index', ['type' => 'pengumuman']))
            ->assertSessionHas('status', 'Postingan berhasil diperbarui.');

        $post->refresh();
        $this->assertSame(today()->toDateString(), $post->published_at->toDateString());
        $this->assertSame('Terbit', $post->statusLabel());

        $this->get('/berita?jenis=pengumuman')
            ->assertOk()
            ->assertSee('Pengumuman Ujian Tengah Semester Ganjil');
        $this->get('/berita/'.$post->slug)
            ->assertOk()
            ->assertSee('Isi pengumuman ujian tengah semester terbaru.');

        // 3. Postingan berjadwal masa depan belum tampil di publik.
        $this->actingAs($editor)->post('/admin/posts', [
            'type' => 'berita',
            'title' => 'Agenda Dies Natalis Kampus Tahun Depan',
            'body' => 'Agenda yang dijadwalkan untuk besok.',
            'status' => 'terbit',
            'published_at' => today()->addDay()->toDateString(),
        ])->assertRedirect(route('admin.posts.index', ['type' => 'berita']));

        $scheduled = Post::query()->where('title', 'Agenda Dies Natalis Kampus Tahun Depan')->firstOrFail();
        $this->assertSame('Terjadwal', $scheduled->statusLabel());

        $this->actingAs($editor)
            ->get('/admin/posts?type=berita')
            ->assertOk()
            ->assertSee('Agenda Dies Natalis Kampus Tahun Depan')
            ->assertSee('Terjadwal');

        $this->get('/berita')->assertOk()->assertDontSee('Agenda Dies Natalis Kampus Tahun Depan');
        $this->get('/berita/'.$scheduled->slug)->assertNotFound();

        // 4. Hapus pengumuman.
        $this->actingAs($editor)
            ->delete(route('admin.posts.destroy', $post))
            ->assertRedirect(route('admin.posts.index', ['type' => 'pengumuman']))
            ->assertSessionHas('status', 'Postingan berhasil dihapus.');

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }

    public function test_validasi_postingan_wajib_judul_dan_isi(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->post('/admin/posts', [
            'type' => 'berita',
            'title' => '',
            'body' => '',
            'status' => 'terbit',
        ])->assertSessionHasErrors([
            'title' => 'Judul wajib diisi.',
            'body' => 'Isi konten wajib diisi.',
        ]);

        $this->assertDatabaseCount('posts', 0);
    }

    public function test_admin_dapat_mencari_dan_memfilter_postingan_di_area_admin(): void
    {
        $admin = User::factory()->admin()->create();

        Post::factory()->berita()->create([
            'title' => 'Riset Hidroponik Tropis Mahasiswa',
            'category' => 'Akademik',
        ]);
        Post::factory()->berita()->create([
            'title' => 'Turnamen Futsal Antar Kampus',
            'category' => 'Kemahasiswaan',
        ]);
        Post::factory()->pengumuman()->create([
            'title' => 'Pengumuman Beasiswa Prestasi',
        ]);

        $this->actingAs($admin)
            ->get('/admin/posts?type=berita&q=hidroponik')
            ->assertOk()
            ->assertSee('Riset Hidroponik Tropis Mahasiswa')
            ->assertDontSee('Turnamen Futsal Antar Kampus');

        $this->actingAs($admin)
            ->get('/admin/posts?type=berita')
            ->assertOk()
            ->assertSee('Turnamen Futsal Antar Kampus')
            ->assertDontSee('Pengumuman Beasiswa Prestasi');

        $this->actingAs($admin)
            ->get('/admin/posts?type=pengumuman&q=beasiswa')
            ->assertOk()
            ->assertSee('Pengumuman Beasiswa Prestasi')
            ->assertDontSee('Riset Hidroponik Tropis Mahasiswa');
    }
}
