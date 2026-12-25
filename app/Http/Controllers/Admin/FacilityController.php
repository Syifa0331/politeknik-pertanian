<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;
use App\Support\TextList;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class FacilityController extends Controller
{
    use HandlesImageUploads;

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Facility::class);

        return $this->listing($request);
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Facility::class);

        return $this->listing($request);
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        Gate::authorize('create', Facility::class);

        $facility = new Facility();
        $this->fillFacility($facility, $request);
        $this->syncUploadedImage($facility, $request, 'facilities');
        $facility->save();

        return redirect()
            ->route('admin.facilities.index')
            ->with('status', 'Fasilitas berhasil disimpan.');
    }

    public function edit(Request $request, Facility $facility): View
    {
        Gate::authorize('update', $facility);

        return $this->listing($request, $facility);
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        Gate::authorize('update', $facility);

        $this->fillFacility($facility, $request);
        $this->syncUploadedImage($facility, $request, 'facilities');
        $facility->save();

        return redirect()
            ->route('admin.facilities.index')
            ->with('status', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        Gate::authorize('delete', $facility);

        $facility->delete();

        return redirect()
            ->route('admin.facilities.index')
            ->with('status', 'Fasilitas berhasil dihapus.');
    }

    private function fillFacility(Facility $facility, FacilityRequest $request): void
    {
        $data = $request->validated();

        $facility->fill([
            'name' => $data['name'],
            'icon' => filled($data['icon'] ?? null) ? $data['icon'] : 'warehouse',
            'summary' => $data['summary'] ?? null,
            'description' => $data['description'],
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ]);

        $facility->specs = TextList::lines($data['specs'] ?? null);
    }

    private function listing(Request $request, ?Facility $editing = null): View
    {
        $q = trim((string) $request->query('q', ''));
        $term = '%'.$q.'%';

        $facilities = Facility::query()
            ->when($q !== '', function (Builder $query) use ($term): void {
                $query->where(function (Builder $sub) use ($term): void {
                    $sub->whereLike('name', $term)
                        ->orWhereLike('summary', $term)
                        ->orWhereLike('description', $term);
                });
            })
            ->ordered()
            ->paginate(8)
            ->withQueryString();

        return view('admin.facilities.index', [
            'facilities' => $facilities,
            'editing' => $editing,
            'q' => $q,
        ]);
    }
}
