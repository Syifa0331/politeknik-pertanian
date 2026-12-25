<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PageRequest;
use App\Models\Page;
use App\Support\TextList;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PageController extends Controller
{
    use HandlesImageUploads;

    /**
     * Halaman sistem yang dipakai portal publik dan tidak boleh dihapus.
     *
     * @var list<string>
     */
    private const SYSTEM_SLUGS = ['profil', 'visi-misi', 'sambutan-direktur'];

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Page::class);

        return $this->listing($request);
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Page::class);

        return $this->listing($request);
    }

    public function store(PageRequest $request): RedirectResponse
    {
        Gate::authorize('create', Page::class);

        $page = new Page();
        $this->persistPage($page, $request);
        $page->slug = $page->generateUniqueSlug((string) $page->title);
        $page->save();

        return redirect()
            ->route('admin.pages.index')
            ->with('status', 'Halaman berhasil disimpan.');
    }

    public function edit(Page $page): View
    {
        Gate::authorize('update', $page);

        return view('admin.pages.form', [
            'page' => $page,
        ]);
    }

    public function update(PageRequest $request, Page $page): RedirectResponse
    {
        Gate::authorize('update', $page);

        $this->persistPage($page, $request);
        $page->save();

        return redirect()
            ->route('admin.pages.edit', $page)
            ->with('status', 'Halaman berhasil diperbarui.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        Gate::authorize('delete', $page);

        if (in_array($page->slug, self::SYSTEM_SLUGS, true)) {
            return redirect()
                ->route('admin.pages.index')
                ->with('error', 'Halaman sistem tidak dapat dihapus.');
        }

        $page->delete();

        return redirect()
            ->route('admin.pages.index')
            ->with('status', 'Halaman berhasil dihapus.');
    }

    public function editSambutan(): View
    {
        $page = $this->systemPage('sambutan-direktur', 'Sambutan Direktur');
        Gate::authorize('update', $page);

        return view('admin.pages.form', [
            'page' => $page,
        ]);
    }

    public function updateSambutan(PageRequest $request): RedirectResponse
    {
        $page = $this->systemPage('sambutan-direktur', 'Sambutan Direktur');
        Gate::authorize('update', $page);

        $this->persistPage($page, $request);
        $page->save();

        return redirect()
            ->route('admin.sambutan.edit')
            ->with('status', 'Sambutan direktur berhasil diperbarui.');
    }

    public function editVisiMisi(): View
    {
        $page = $this->systemPage('visi-misi', 'Visi & Misi');
        Gate::authorize('update', $page);

        return view('admin.pages.form', [
            'page' => $page,
        ]);
    }

    public function updateVisiMisi(PageRequest $request): RedirectResponse
    {
        $page = $this->systemPage('visi-misi', 'Visi & Misi');
        Gate::authorize('update', $page);

        $this->persistPage($page, $request);
        $page->save();

        return redirect()
            ->route('admin.visi-misi.edit')
            ->with('status', 'Visi & misi berhasil diperbarui.');
    }

    private function systemPage(string $slug, string $defaultTitle): Page
    {
        return Page::query()->firstOrCreate(
            ['slug' => $slug],
            [
                'title' => $defaultTitle,
                'subtitle' => $defaultTitle,
                'content' => '',
                'image' => null,
                'meta' => [],
            ]
        );
    }

    private function persistPage(Page $page, PageRequest $request): void
    {
        $data = $request->validated();

        $page->fill([
            'title' => $data['title'],
            'subtitle' => $data['subtitle'] ?? null,
            'content' => $data['content'] ?? null,
        ]);

        $meta = is_array($page->meta) ? $page->meta : [];

        foreach ([
            'eyebrow',
            'description',
            'vision_label',
            'vision_title',
            'vision_description',
            'mission_label',
            'mission_title',
            'name',
            'role',
            'image_alt',
        ] as $key) {
            if (! array_key_exists($key, $data)) {
                continue;
            }

            $value = is_string($data[$key]) ? trim($data[$key]) : $data[$key];

            if ($value === null || $value === '') {
                unset($meta[$key]);
            } else {
                $meta[$key] = $value;
            }
        }

        if ($page->slug === 'visi-misi' && array_key_exists('missions', $data)) {
            $meta['missions'] = TextList::lines($data['missions']);
        }

        if ($page->slug === 'profil') {
            if (blank($meta['eyebrow'] ?? null) && filled($page->subtitle)) {
                $meta['eyebrow'] = $page->subtitle;
            }

            if (blank($meta['description'] ?? null) && filled($page->content)) {
                $meta['description'] = $page->content;
            }
        }

        $page->meta = $meta === [] ? null : $meta;

        $this->syncUploadedImage($page, $request, 'pages');
    }

    private function listing(Request $request, ?Page $editing = null): View
    {
        $q = trim((string) $request->query('q', ''));
        $term = '%'.$q.'%';

        $pages = Page::query()
            ->when($q !== '', function (Builder $query) use ($term): void {
                $query->where(function (Builder $sub) use ($term): void {
                    $sub->whereLike('title', $term)
                        ->orWhereLike('slug', $term)
                        ->orWhereLike('subtitle', $term)
                        ->orWhereLike('content', $term);
                });
            })
            ->orderBy('id')
            ->paginate(8)
            ->withQueryString();

        return view('admin.pages.index', [
            'pages' => $pages,
            'editing' => $editing,
            'q' => $q,
            'systemSlugs' => self::SYSTEM_SLUGS,
        ]);
    }
}
