<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SiteLinkRequest;
use App\Models\SiteLink;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SiteLinkController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', SiteLink::class);

        return $this->listing($request);
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', SiteLink::class);

        return $this->listing($request);
    }

    public function store(SiteLinkRequest $request): RedirectResponse
    {
        Gate::authorize('create', SiteLink::class);

        $data = $request->validated();
        $link = new SiteLink();
        $this->fillLink($link, $data);
        $link->save();

        return redirect()
            ->route('admin.site-links.index')
            ->with('status', 'Tautan berhasil disimpan.');
    }

    public function edit(Request $request, SiteLink $siteLink): View
    {
        Gate::authorize('update', $siteLink);

        return $this->listing($request, $siteLink);
    }

    public function update(SiteLinkRequest $request, SiteLink $siteLink): RedirectResponse
    {
        Gate::authorize('update', $siteLink);

        $this->fillLink($siteLink, $request->validated());
        $siteLink->save();

        return redirect()
            ->route('admin.site-links.index')
            ->with('status', 'Tautan berhasil diperbarui.');
    }

    public function destroy(SiteLink $siteLink): RedirectResponse
    {
        Gate::authorize('delete', $siteLink);

        $siteLink->delete();

        return redirect()
            ->route('admin.site-links.index')
            ->with('status', 'Tautan berhasil dihapus.');
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function fillLink(SiteLink $link, array $data): void
    {
        $link->fill([
            'group_name' => $data['group_name'],
            'label' => $data['label'],
            'url' => $data['url'],
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ]);
    }

    private function listing(Request $request, ?SiteLink $editing = null): View
    {
        $q = trim((string) $request->query('q', ''));
        $term = '%'.$q.'%';

        $links = SiteLink::query()
            ->when($q !== '', function (Builder $query) use ($term): void {
                $query->where(function (Builder $sub) use ($term): void {
                    $sub->whereLike('group_name', $term)
                        ->orWhereLike('label', $term)
                        ->orWhereLike('url', $term);
                });
            })
            ->orderBy('group_name')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(8)
            ->withQueryString();

        $groups = SiteLink::query()
            ->orderBy('group_name')
            ->distinct()
            ->pluck('group_name')
            ->all();

        return view('admin.site-links.index', [
            'links' => $links,
            'editing' => $editing,
            'q' => $q,
            'groups' => $groups,
        ]);
    }
}
