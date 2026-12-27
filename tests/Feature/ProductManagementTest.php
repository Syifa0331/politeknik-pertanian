<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\CreatesFakeImageUploads;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use CreatesFakeImageUploads;
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        config(['filesystems.default' => 'public']);
        Storage::fake('public');

        $this->admin = User::factory()->admin()->create();
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Madu Hutan Asli 500ml',
            'business_unit' => 'Unit Lebah Kampus',
            'category' => 'olahan pangan',
            'description' => 'Madu hutan murni dari lebah liar.',
            'price' => 85000,
            'unit' => 'botol',
            'availability' => 'tersedia',
            'whatsapp_number' => '628111222333',
            'is_featured' => '1',
            'is_published' => '1',
        ], $overrides);
    }

    public function test_admin_dapat_membuat_produk_dengan_gambar_dan_slug_unik_untuk_nama_sama(): void
    {
        $this->actingAs($this->admin)->post('/admin/products', $this->payload([
            'image' => $this->fakeImageUpload('madu.png'),
        ]))->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('status', 'Produk berhasil disimpan.');

        $product = Product::query()->where('slug', 'madu-hutan-asli-500ml')->firstOrFail();

        $this->assertSame('Madu Hutan Asli 500ml', $product->name);
        $this->assertSame('olahan pangan', $product->category->value);
        $this->assertSame(85000, $product->price);
        $this->assertTrue($product->is_published);
        $this->assertTrue($product->is_featured);
        $this->assertStringStartsWith('products/', $product->image);
        Storage::disk('public')->assertExists($product->image);
        $this->assertSame(Storage::disk('public')->url($product->image), $product->image_url);

        // Produk terbit langsung tampil di katalog dan halaman detailnya.
        $this->get('/produk')
            ->assertOk()
            ->assertSee('Madu Hutan Asli 500ml');
        $this->get('/produk/madu-hutan-asli-500ml')
            ->assertOk()
            ->assertSee('Madu Hutan Asli 500ml')
            ->assertSee('Pesan via WhatsApp');

        // Nama sama → slug berbeda dengan akhiran -2.
        $this->actingAs($this->admin)->post('/admin/products', $this->payload([
            'image' => $this->fakeImageUpload('madu-kedua.png'),
        ]))->assertRedirect(route('admin.products.index'));

        $second = Product::query()->where('slug', 'madu-hutan-asli-500ml-2')->firstOrFail();
        $this->assertSame('Madu Hutan Asli 500ml', $second->name);
        $this->assertNotSame($product->id, $second->id);

        // Pencarian di area admin memakai whereLike.
        $this->actingAs($this->admin)
            ->get('/admin/products?q=madu')
            ->assertOk()
            ->assertSee('Madu Hutan Asli 500ml');
    }

    public function test_unggahan_gambar_disimpan_pada_disk_yang_diatur_di_konfigurasi(): void
    {
        Storage::fake('uploads_alt');
        config(['filesystems.default' => 'uploads_alt']);

        $this->actingAs($this->admin)->post('/admin/products', $this->payload([
            'image' => $this->fakeImageUpload('madu.png'),
        ]))->assertRedirect(route('admin.products.index'));

        $product = Product::query()->firstOrFail();

        $this->assertStringStartsWith('products/', $product->image);
        Storage::disk('uploads_alt')->assertExists($product->image);
        Storage::disk('public')->assertMissing($product->image);
        $this->assertSame(Storage::url($product->image), $product->image_url);
        $this->assertSame(Storage::disk('uploads_alt')->url($product->image), $product->image_url);
    }

    public function test_harga_negatif_dan_input_tidak_valid_ditolak_dengan_pesan_error(): void
    {
        $this->actingAs($this->admin)->post('/admin/products', $this->payload(['price' => -1]))
            ->assertSessionHasErrors(['price' => 'Harga tidak boleh negatif.']);

        $this->actingAs($this->admin)->post('/admin/products', $this->payload(['price' => '12.5']))
            ->assertSessionHasErrors(['price' => 'Harga harus berupa bilangan bulat rupiah.']);

        $this->actingAs($this->admin)->post('/admin/products', $this->payload(['whatsapp_number' => '081234567890']))
            ->assertSessionHasErrors(['whatsapp_number' => 'Nomor WhatsApp harus diawali 62 dan hanya berisi angka.']);

        $this->actingAs($this->admin)->post('/admin/products', $this->payload(['category' => 'perkebunan']))
            ->assertSessionHasErrors(['category' => 'Kategori harus salah satu dari: pertanian, peternakan, perikanan, olahan pangan.']);

        $this->actingAs($this->admin)->post('/admin/products', $this->payload(['availability' => 'preorder']))
            ->assertSessionHasErrors(['availability' => 'Ketersediaan harus tersedia atau habis.']);

        $this->actingAs($this->admin)->post('/admin/products', $this->payload(['name' => str_repeat('a', 151)]))
            ->assertSessionHasErrors(['name' => 'Nama produk maksimal 150 karakter.']);

        $this->assertDatabaseCount('products', 0);
    }

    public function test_gambar_lebih_dari_2mb_ditolak_dengan_pesan_error(): void
    {
        $this->actingAs($this->admin)->post('/admin/products', $this->payload([
            'image' => $this->fakeImageUpload('besar.png', true),
        ]))->assertSessionHasErrors(['image' => 'Ukuran gambar maksimal 2 MB.']);

        $this->assertDatabaseCount('products', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_produk_draf_tidak_tampil_di_katalog_dan_detail_404_sedangkan_unggulan_beranda_maksimal_empat(): void
    {
        $featured = collect(range(1, 5))->map(
            fn (int $number): Product => Product::factory()
                ->published()
                ->featured()
                ->create(['name' => 'Produk Unggulan Nomor '.$number])
        );

        $draft = Product::factory()->featured()->draft()->create([
            'name' => 'Produk Unggulan Draf Tersembunyi',
        ]);

        Product::factory()->published()->create([
            'name' => 'Produk Biasa Terbit',
        ]);

        // Katalog hanya memuat produk terbit (5 unggulan + 1 biasa = 6 produk).
        $this->get('/produk')
            ->assertOk()
            ->assertSee('Menampilkan 1–6 dari 6 produk')
            ->assertSee('Produk Biasa Terbit')
            ->assertSee('Produk Unggulan Nomor 5')
            ->assertDontSee('Produk Unggulan Draf Tersembunyi');

        // Detail produk draf 404.
        $this->get('/produk/'.$draft->slug)->assertNotFound();

        // Beranda hanya menampilkan 4 produk unggulan terbit (urutan created_at desc, id desc).
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Produk Unggulan Kampus')
            ->assertSee('Produk Unggulan Nomor 5')
            ->assertSee('Produk Unggulan Nomor 4')
            ->assertSee('Produk Unggulan Nomor 3')
            ->assertSee('Produk Unggulan Nomor 2')
            ->assertDontSee('Produk Unggulan Nomor 1')
            ->assertDontSee('Produk Unggulan Draf Tersembunyi')
            ->assertDontSee('Produk Biasa Terbit');

        $this->assertSame(4, substr_count($response->getContent(), '>Detail</a>'));

        // Produk unggulan yang belum terbit tetap tidak tampil walau ada di database.
        $this->assertCount(5, $featured);
        $this->assertTrue($draft->is_featured);
        $this->assertFalse($draft->is_published);
    }

    public function test_tombol_whatsapp_memuat_nama_produk_dan_status_terbit_dari_checkbox(): void
    {
        // Form mengirim hidden input 0 saat checkbox tidak dicentang → tersimpan sebagai draf.
        $this->actingAs($this->admin)->post('/admin/products', $this->payload([
            'name' => 'Madu Hutan Asli 500ml',
            'whatsapp_number' => '628111222333',
            'is_published' => '0',
            'is_featured' => '0',
        ]))->assertRedirect(route('admin.products.index'));

        $product = Product::query()->where('name', 'Madu Hutan Asli 500ml')->firstOrFail();
        $this->assertFalse($product->is_published);
        $this->assertFalse($product->is_featured);

        $this->get('/produk')->assertOk()->assertDontSee('Madu Hutan Asli 500ml');
        $this->get('/produk/'.$product->slug)->assertNotFound();

        // Terbitkan dan tandai unggulan lewat form edit.
        $this->actingAs($this->admin)->put(route('admin.products.update', $product), $this->payload([
            'name' => 'Madu Hutan Asli 500ml',
            'whatsapp_number' => '628111222333',
            'is_published' => '1',
            'is_featured' => '1',
        ]))->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('status', 'Produk berhasil diperbarui.');

        $product->refresh();
        $this->assertTrue($product->is_published);
        $this->assertTrue($product->is_featured);

        $message = 'Halo, saya ingin memesan Madu Hutan Asli 500ml (botol) dari Unit Lebah Kampus. Apakah produk tersedia?';

        $this->get('/produk/'.$product->slug)
            ->assertOk()
            ->assertSee('Madu Hutan Asli 500ml')
            ->assertSee('Pesan via WhatsApp')
            ->assertSee('https://wa.me/628111222333?text='.rawurlencode($message), false);

        $this->get('/')->assertOk()->assertSee('Madu Hutan Asli 500ml');
        
        // Hapus produk lewat area admin.
        $this->actingAs($this->admin)->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('status', 'Produk berhasil dihapus.');
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_admin_dapat_mengganti_menghapus_gambar_dan_menghapus_produk(): void
    {
        $this->actingAs($this->admin)->post('/admin/products', $this->payload([
            'image' => $this->fakeImageUpload('awal.png'),
        ]))->assertRedirect(route('admin.products.index'));

        $product = Product::query()->firstOrFail();
        $oldImage = $product->image;
        Storage::disk('public')->assertExists($oldImage);

        // Ganti gambar: gambar lama dihapus dari disk.
        $this->actingAs($this->admin)->put(route('admin.products.update', $product), $this->payload([
            'image' => $this->fakeImageUpload('baru.png'),
        ]))->assertRedirect(route('admin.products.index'));

        $product->refresh();
        $newImage = $product->image;

        $this->assertNotSame($oldImage, $newImage);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($newImage);

        // Hapus produk: berkas gambar ikut dihapus.
        $this->actingAs($this->admin)->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        Storage::disk('public')->assertMissing($newImage);
    }
}
