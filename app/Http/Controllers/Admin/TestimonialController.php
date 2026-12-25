<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TestimonialRequest;
use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Testimonial::class);

        return $this->listing($request);
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Testimonial::class);

        return $this->listing($request);
    }

    public function store(TestimonialRequest $request): RedirectResponse
    {
        Gate::authorize('create', Testimonial::class);

        $data = $request->validated();
        $testimonial = new Testimonial();
        $this->fillTestimonial($testimonial, $data);
        $testimonial->save();

        return redirect()
            ->route('admin.testimonials.index')
            ->with('status', 'Testimoni berhasil disimpan.');
    }

    public function edit(Request $request, Testimonial $testimonial): View
    {
        Gate::authorize('update', $testimonial);

        return $this->listing($request, $testimonial);
    }

    public function update(TestimonialRequest $request, Testimonial $testimonial): RedirectResponse
    {
        Gate::authorize('update', $testimonial);

        $this->fillTestimonial($testimonial, $request->validated());
        $testimonial->save();

        return redirect()
            ->route('admin.testimonials.index')
            ->with('status', 'Testimoni berhasil diperbarui.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        Gate::authorize('delete', $testimonial);

        $testimonial->delete();

        return redirect()
            ->route('admin.testimonials.index')
            ->with('status', 'Testimoni berhasil dihapus.');
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function fillTestimonial(Testimonial $testimonial, array $data): void
    {
        $testimonial->fill([
            'quote' => $data['quote'],
            'name' => $data['name'],
            'role' => $data['role'],
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ]);
    }

    private function listing(Request $request, ?Testimonial $editing = null): View
    {
        $q = trim((string) $request->query('q', ''));
        $term = '%'.$q.'%';

        $testimonials = Testimonial::query()
            ->when($q !== '', function (Builder $query) use ($term): void {
                $query->where(function (Builder $sub) use ($term): void {
                    $sub->whereLike('name', $term)
                        ->orWhereLike('role', $term)
                        ->orWhereLike('quote', $term);
                });
            })
            ->ordered()
            ->paginate(8)
            ->withQueryString();

        return view('admin.testimonials.index', [
            'testimonials' => $testimonials,
            'editing' => $editing,
            'q' => $q,
        ]);
    }
}
