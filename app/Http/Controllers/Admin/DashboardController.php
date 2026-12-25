<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                [
                    'label' => 'Total Produk',
                    'value' => Product::query()->count(),
                    'description' => 'Seluruh produk unit usaha',
                    'icon' => 'inventory_2',
                ],
                [
                    'label' => 'Produk Terbit',
                    'value' => Product::query()->published()->count(),
                    'description' => 'Tampil di katalog publik',
                    'icon' => 'verified',
                ],
                [
                    'label' => 'Produk Unggulan',
                    'value' => Product::query()->published()->featured()->count(),
                    'description' => 'Terbit dan tampil di beranda',
                    'icon' => 'star',
                ],
                [
                    'label' => 'Berita',
                    'value' => Post::query()->berita()->count(),
                    'description' => 'Artikel berita kampus',
                    'icon' => 'newspaper',
                ],
                [
                    'label' => 'Pengumuman',
                    'value' => Post::query()->pengumuman()->count(),
                    'description' => 'Informasi resmi kampus',
                    'icon' => 'campaign',
                ],
                [
                    'label' => 'Pengguna',
                    'value' => User::query()->count(),
                    'description' => 'Akun Admin dan Editor',
                    'icon' => 'group',
                ],
            ],
        ]);
    }
}
