<?php

namespace App\Http\Controllers;

use App\Enums\PostType;
use App\Enums\ProductAvailability;
use App\Enums\ProductCategory;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Support\TextList;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function beranda(): View
    {
        $latestNews = $this->postsQuery()
            ->where('type', PostType::Berita->value)
            ->limit(2)
            ->get()
            ->map(fn (Post $post): array => $this->transformPost($post))
            ->all();

        $announcements = $this->postsQuery()
            ->where('type', PostType::Pengumuman->value)
            ->limit(4)
            ->get()
            ->map(fn (Post $post): array => $this->transformPost($post))
            ->all();

        $featuredProducts = Product::query()
            ->published()
            ->featured()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(4)
            ->get()
            ->map(fn (Product $product): array => $this->transformProduct($product))
            ->all();

        return $this->page('public.beranda', [
            'heroSlides' => $this->heroSlides(),
            'director' => $this->director(),
            'latestNews' => $latestNews,
            'announcements' => $announcements,
            'studyPrograms' => $this->studyPrograms(),
            'facilities' => array_slice($this->facilities(), 0, 4),
            'featuredProducts' => $featuredProducts,
            'testimonials' => $this->testimonials(),
        ]);
    }

    public function profil(): View
    {
        return $this->page('public.profil', [
            'profile' => $this->profile(),
            'studyPrograms' => $this->studyPrograms(),
            'profileFacilities' => array_slice($this->facilities(), 0, 3),
        ]);
    }

    public function programStudi(): View
    {
        return $this->page('public.program-studi', [
            'studyPrograms' => $this->studyPrograms(),
        ]);
    }

    public function fasilitas(): View
    {
        return $this->page('public.fasilitas', [
            'facilities' => $this->facilities(),
        ]);
    }

    public function beritaIndex(Request $request): View
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'jenis' => in_array($request->query('jenis'), ['berita', 'pengumuman'], true)
                ? (string) $request->query('jenis')
                : 'semua',
        ];

        $query = $this->postsQuery();

        if ($filters['jenis'] !== 'semua') {
            $query->where('type', $filters['jenis']);
        }

        if ($filters['q'] !== '') {
            $term = '%'.$filters['q'].'%';

            $query->where(function (Builder $sub) use ($term): void {
                $sub->whereLike('title', $term)
                    ->orWhereLike('excerpt', $term)
                    ->orWhereLike('category', $term)
                    ->orWhereLike('body', $term)
                    ->orWhereLike('author_name', $term);
            });
        }

        $posts = $query->paginate(4)->withQueryString();
        $posts->through(fn (Post $post): array => $this->transformPost($post));

        $selectedPost = null;
        $selectedSlug = trim((string) $request->query('berita', ''));

        if ($selectedSlug !== '') {
            $selected = Post::query()
                ->published()
                ->with('author')
                ->where('slug', $selectedSlug)
                ->first();

            if ($selected !== null) {
                $selectedPost = $this->transformPost($selected);
            }
        }

        if ($selectedPost === null && $posts->isNotEmpty()) {
            $selectedPost = $posts->first();
        }

        return $this->page('public.berita.index', [
            'posts' => $posts,
            'selectedPost' => $selectedPost,
            'filters' => $filters,
        ], 'compact');
    }

    public function beritaDetail(string $slug): View
    {
        $post = Post::query()
            ->published()
            ->with('author')
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedPosts = Post::query()
            ->published()
            ->with('author')
            ->where('type', $post->type->value)
            ->whereKeyNot($post->getKey())
            ->latestPublished()
            ->limit(3)
            ->get()
            ->map(fn (Post $item): array => $this->transformPost($item))
            ->all();

        return $this->page('public.berita.show', [
            'post' => $this->transformPost($post),
            'relatedPosts' => $relatedPosts,
        ], 'compact');
    }

    public function katalog(Request $request): View
    {
        $categories = ['semua' => 'Semua'];

        foreach (ProductCategory::cases() as $category) {
            $categories[$category->slug()] = $category->label();
        }

        $requestedCategory = (string) $request->query('kategori', 'semua');

        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'kategori' => array_key_exists($requestedCategory, $categories) ? $requestedCategory : 'semua',
        ];

        $query = Product::query()->published();

        if ($filters['kategori'] !== 'semua') {
            $category = ProductCategory::fromSlug($filters['kategori']);

            if ($category !== null) {
                $query->inCategory($category);
            }
        }

        if ($filters['q'] !== '') {
            $term = '%'.$filters['q'].'%';

            $query->where(function (Builder $sub) use ($term): void {
                $sub->whereLike('name', $term)
                    ->orWhereLike('business_unit', $term)
                    ->orWhereLike('description', $term);
            });
        }

        $products = $query->orderBy('id')->paginate(9)->withQueryString();
        $products->through(fn (Product $product): array => $this->transformProduct($product));

        return $this->page('public.produk.index', [
            'products' => $products,
            'filters' => $filters,
            'categories' => $categories,
        ], 'compact');
    }

    public function produkDetail(string $slug): View
    {
        $product = Product::query()
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        return $this->page('public.produk.show', [
            'product' => $this->transformProduct($product),
        ], 'compact');
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function page(string $view, array $data = [], string $footerVariant = 'full'): View
    {
        return view($view, array_merge([
            'site' => $this->site(),
            'footerVariant' => $footerVariant,
        ], $data));
    }

    private function postsQuery(): Builder
    {
        return Post::query()
            ->published()
            ->with('author')
            ->latestPublished();
    }

    /**
     * @return array<string, mixed>
     */
    private function site(): array
    {
        $links = SiteLink::query()->ordered()->get();

        $siakadUrl = $links->first(
            fn (SiteLink $link): bool => Str::contains(Str::lower($link->label), 'siakad')
        )?->url ?? '#';

        $pmbUrl = $links->first(
            fn (SiteLink $link): bool => Str::contains(Str::lower($link->label), ['spmb', 'pmb', 'pendaftaran'])
        )?->url ?? '#';

        $footerGroups = [
            [
                'title' => 'Navigasi Portal',
                'links' => [
                    ['label' => 'Beranda', 'url' => route('beranda')],
                    ['label' => 'Profil, Visi-Misi & Prodi', 'url' => route('profil')],
                    ['label' => 'Program Studi', 'url' => route('program-studi')],
                    ['label' => 'Fasilitas Kampus', 'url' => route('fasilitas')],
                    ['label' => 'Berita & Pengumuman', 'url' => route('berita.index')],
                    ['label' => 'Katalog Produk Unit Usaha', 'url' => route('produk.index')],
                ],
            ],
        ];

        foreach ($links->groupBy('group_name') as $groupName => $items) {
            $footerGroups[] = [
                'title' => (string) $groupName,
                'links' => $items->map(fn (SiteLink $link): array => [
                    'label' => $link->label,
                    'url' => $this->resolveUrl($link->url),
                ])->values()->all(),
            ];
        }

        return [
            'name' => 'Politeknik Pertanian Nusantara',
            'short_name' => 'Politani Nusantara',
            'tagline' => 'Pendidikan Vokasi & Unit Usaha Agrikultur',
            'topbar' => 'Kampus Vokasi Agrikultur Terakreditasi Unggul • Tahun Akademik 2026/2027',
            'address' => 'Jl. Raya Agro Industri No. 45, Kabupaten Bogor, Jawa Barat 16610',
            'phone' => '(0251) 862-4510',
            'email' => 'humas@politaninusantara.ac.id',
            'copyright' => '© 2026 Politeknik Pertanian Nusantara. Hak Cipta Dilindungi.',
            'wa_note' => 'Pemesanan produk unit usaha dilayani langsung via WhatsApp resmi.',
            'links' => [
                'siakad' => $this->resolveUrl($siakadUrl),
                'pmb' => $this->resolveUrl($pmbUrl),
                'admin' => route('admin.login'),
            ],
            'footer_groups' => $footerGroups,
        ];
    }

    private function resolveUrl(?string $url): string
    {
        $url = trim((string) $url);

        return $url === '' ? '#' : $url;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function heroSlides(): array
    {
        $slides = HeroSlide::query()
            ->active()
            ->get()
            ->map(function (HeroSlide $slide): array {
                return [
                    'eyebrow' => (string) ($slide->eyebrow ?? ''),
                    'title' => $slide->title,
                    'description' => (string) ($slide->description ?? ''),
                    'image' => $slide->image_url,
                    'image_alt' => filled($slide->image_alt) ? $slide->image_alt : $slide->title,
                    'primary_cta' => [
                        'label' => filled($slide->primary_cta_label) ? $slide->primary_cta_label : 'Lihat Katalog Produk',
                        'url' => $this->resolveUrl($slide->primary_cta_url) === '#' ? route('produk.index') : $slide->primary_cta_url,
                    ],
                    'secondary_cta' => [
                        'label' => filled($slide->secondary_cta_label) ? $slide->secondary_cta_label : 'Profil & Program Studi',
                        'url' => $this->resolveUrl($slide->secondary_cta_url) === '#' ? route('profil') : $slide->secondary_cta_url,
                    ],
                ];
            })
            ->values()
            ->all();

        if ($slides !== []) {
            return $slides;
        }

        // Cadangan aman bila belum ada slide aktif di database.
        return [[
            'eyebrow' => 'Portal Resmi Kampus',
            'title' => 'Politeknik Pertanian Nusantara',
            'description' => 'Portal resmi pendidikan vokasi agrikultur dan unit usaha kampus.',
            'image' => asset('images/hero-campus-agri.jpg'),
            'image_alt' => 'Kampus Politeknik Pertanian Nusantara',
            'primary_cta' => ['label' => 'Lihat Katalog Produk', 'url' => route('produk.index')],
            'secondary_cta' => ['label' => 'Profil & Program Studi', 'url' => route('profil')],
        ]];
    }

    /**
     * @return array<string, mixed>|null
     */
    private function director(): ?array
    {
        $page = $this->findPage('sambutan-direktur');

        if ($page === null) {
            return null;
        }

        $meta = is_array($page->meta) ? $page->meta : [];

        return [
            'eyebrow' => (string) ($meta['eyebrow'] ?? $page->subtitle ?? 'Sambutan Direktur'),
            'title' => $page->title,
            'quote' => (string) ($page->content ?? ''),
            'name' => (string) ($meta['name'] ?? ''),
            'role' => (string) ($meta['role'] ?? ''),
            'image' => $page->image_url,
            'image_alt' => (string) ($meta['image_alt'] ?? $meta['name'] ?? $page->title),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function profile(): array
    {
        $profil = $this->findPage('profil');
        $visiMisi = $this->findPage('visi-misi');

        $profilMeta = is_array($profil?->meta) ? $profil->meta : [];
        $visiMeta = is_array($visiMisi?->meta) ? $visiMisi->meta : [];

        $missions = $visiMeta['missions'] ?? [];
        $missions = is_array($missions) ? $missions : TextList::lines($missions);

        return [
            'eyebrow' => (string) ($profilMeta['eyebrow'] ?? $profil?->subtitle ?? 'Tentang Institusi'),
            'title' => $profil?->title ?? 'Profil Institusi',
            'description' => (string) ($profilMeta['description'] ?? $profil?->content ?? ''),
            'vision_label' => (string) ($visiMeta['vision_label'] ?? $visiMisi?->subtitle ?? 'Visi'),
            'vision_title' => (string) ($visiMeta['vision_title'] ?? $visiMisi?->title ?? ''),
            'vision_description' => (string) ($visiMeta['vision_description'] ?? $visiMisi?->content ?? ''),
            'mission_label' => (string) ($visiMeta['mission_label'] ?? 'Misi'),
            'mission_title' => (string) ($visiMeta['mission_title'] ?? ''),
            'missions' => array_values(array_filter(
                array_map(static fn (mixed $item): string => trim((string) $item), $missions),
                static fn (string $item): bool => $item !== ''
            )),
        ];
    }

    private function findPage(string $slug): ?Page
    {
        return Page::query()->where('slug', $slug)->first();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function studyPrograms(): array
    {
        return StudyProgram::query()
            ->ordered()
            ->get()
            ->map(fn (StudyProgram $program): array => [
                'slug' => $program->slug,
                'name' => $program->name,
                'degree' => $program->degree,
                'degree_label' => $program->degreeLabel(),
                'accreditation' => $program->accreditation,
                'icon' => filled($program->icon) ? $program->icon : 'school',
                'short' => (string) ($program->summary ?? ''),
                'description' => $program->description,
                'competencies' => is_array($program->competencies) ? array_values($program->competencies) : [],
            ])
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function facilities(): array
    {
        return Facility::query()
            ->ordered()
            ->get()
            ->map(fn (Facility $facility): array => [
                'slug' => $facility->slug,
                'name' => $facility->name,
                'icon' => filled($facility->icon) ? $facility->icon : 'warehouse',
                'short' => (string) ($facility->summary ?? ''),
                'description' => $facility->description,
                'image' => $facility->image_url,
                'image_alt' => $facility->name,
                'specs' => is_array($facility->specs) ? array_values($facility->specs) : [],
            ])
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function testimonials(): array
    {
        return Testimonial::query()
            ->ordered()
            ->get()
            ->map(fn (Testimonial $testimonial): array => [
                'quote' => $testimonial->quote,
                'name' => $testimonial->name,
                'role' => $testimonial->role,
            ])
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function transformPost(Post $post): array
    {
        $type = $post->type instanceof PostType ? $post->type : PostType::from((string) $post->type);
        $body = $post->bodyParagraphs();

        return [
            'slug' => $post->slug,
            'type' => $type->value,
            'category' => filled($post->category) ? $post->category : $type->label(),
            'title' => $post->title,
            'excerpt' => filled($post->excerpt)
                ? $post->excerpt
                : Str::limit(implode(' ', $body), 160),
            'body' => $body,
            'published_at' => $post->published_at?->toDateString() ?? '',
            'published_label' => $this->formatDate($post->published_at),
            'author' => $post->authorDisplayName(),
            'image' => $post->image_url,
            'image_alt' => filled($post->image_alt) ? $post->image_alt : $post->title,
            'url' => route('berita.detail', $post->slug),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function transformProduct(Product $product): array
    {
        $category = $product->category instanceof ProductCategory
            ? $product->category
            : ProductCategory::tryFrom((string) $product->category);

        $availability = $product->availability instanceof ProductAvailability
            ? $product->availability
            : ProductAvailability::tryFrom((string) $product->availability);

        return [
            'slug' => $product->slug,
            'name' => $product->name,
            'business_unit' => $product->business_unit,
            'category' => $category?->value ?? '',
            'category_slug' => $category?->slug() ?? '',
            'category_label' => $product->category_label,
            'description' => $product->description,
            'price' => (int) $product->price,
            'price_label' => $product->price_label,
            'price_unit' => $product->price_unit,
            'unit' => $product->unit,
            'unit_label' => $product->unit,
            'availability' => $availability?->value ?? 'tersedia',
            'availability_label' => $product->availability_label,
            'image' => $product->image_url,
            'image_alt' => $product->name,
            'whatsapp_number' => $product->whatsapp_number,
            'whatsapp_url' => $product->whatsapp_url,
            'is_featured' => (bool) $product->is_featured,
            'is_published' => (bool) $product->is_published,
        ];
    }

    private function formatDate(CarbonInterface|string|null $date): string
    {
        if ($date === null || $date === '') {
            return '';
        }

        $carbon = $date instanceof CarbonInterface ? $date : Carbon::parse($date);

        return $carbon->locale('id')->translatedFormat('j F Y');
    }
}
