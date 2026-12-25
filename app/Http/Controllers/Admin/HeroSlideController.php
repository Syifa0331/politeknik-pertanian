<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HeroSlideRequest;
use App\Models\HeroSlide;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class HeroSlideController extends Controller
{
    use HandlesImageUploads;

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', HeroSlide::class);

        return $this->listing($request);
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', HeroSlide::class);

        return $this->listing($request);
    }

    public function store(HeroSlideRequest $request): RedirectResponse
    {
        Gate::authorize('create', HeroSlide::class);

        $slide = new HeroSlide();
        $this->fillSlide($slide, $request);
        $this->syncUploadedImage($slide, $request, 'hero-slides');
        $slide->save();

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('status', 'Hero slide berhasil disimpan.');
    }

    public function edit(Request $request, HeroSlide $heroSlide): View
    {
        Gate::authorize('update', $heroSlide);

        return $this->listing($request, $heroSlide);
    }

    public function update(HeroSlideRequest $request, HeroSlide $heroSlide): RedirectResponse
    {
        Gate::authorize('update', $heroSlide);

        $this->fillSlide($heroSlide, $request);
        $this->syncUploadedImage($heroSlide, $request, 'hero-slides');
        $heroSlide->save();

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('status', 'Hero slide berhasil diperbarui.');
    }

    public function destroy(HeroSlide $heroSlide): RedirectResponse
    {
        Gate::authorize('delete', $heroSlide);

        $heroSlide->delete();

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('status', 'Hero slide berhasil dihapus.');
    }

    private function fillSlide(HeroSlide $slide, HeroSlideRequest $request): void
    {
        $data = $request->validated();

        $slide->fill([
            'eyebrow' => $data['eyebrow'] ?? null,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'image_alt' => $data['image_alt'] ?? null,
            'primary_cta_label' => $data['primary_cta_label'] ?? null,
            'primary_cta_url' => $data['primary_cta_url'] ?? null,
            'secondary_cta_label' => $data['secondary_cta_label'] ?? null,
            'secondary_cta_url' => $data['secondary_cta_url'] ?? null,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => $request->has('is_active')
                ? $request->boolean('is_active')
                : ($slide->exists ? (bool) $slide->is_active : true),
        ]);
    }

    private function listing(Request $request, ?HeroSlide $editing = null): View
    {
        $q = trim((string) $request->query('q', ''));
        $term = '%'.$q.'%';

        $slides = HeroSlide::query()
            ->when($q !== '', function (Builder $query) use ($term): void {
                $query->where(function (Builder $sub) use ($term): void {
                    $sub->whereLike('title', $term)->orWhereLike('eyebrow', $term);
                });
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(8)
            ->withQueryString();

        return view('admin.hero-slides.index', [
            'slides' => $slides,
            'editing' => $editing,
            'q' => $q,
        ]);
    }
}
