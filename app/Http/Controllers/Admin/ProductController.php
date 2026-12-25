<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ProductAvailability;
use App\Enums\ProductCategory;
use App\Http\Controllers\Admin\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProductController extends Controller
{
    use HandlesImageUploads;

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Product::class);

        return $this->listing($request);
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Product::class);

        return $this->listing($request);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        Gate::authorize('create', Product::class);

        $data = $request->validated();
        $product = new Product();
        $this->fillProduct($product, $request, $data);
        $this->syncUploadedImage($product, $request, 'products');
        $product->save();

        return redirect()
            ->route('admin.products.index')
            ->with('status', 'Produk berhasil disimpan.');
    }

    public function edit(Request $request, Product $product): View
    {
        Gate::authorize('update', $product);

        return $this->listing($request, $product);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        Gate::authorize('update', $product);

        $data = $request->validated();
        $this->fillProduct($product, $request, $data);
        $this->syncUploadedImage($product, $request, 'products');
        $product->save();

        return redirect()
            ->route('admin.products.index')
            ->with('status', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        Gate::authorize('delete', $product);

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('status', 'Produk berhasil dihapus.');
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function fillProduct(Product $product, Request $request, array $data): void
    {
        $product->fill([
            'name' => $data['name'],
            'business_unit' => $data['business_unit'],
            'category' => ProductCategory::from($data['category']),
            'description' => $data['description'],
            'price' => (int) $data['price'],
            'unit' => $data['unit'],
            'availability' => ProductAvailability::from($data['availability']),
            'whatsapp_number' => $data['whatsapp_number'],
            'is_featured' => $request->boolean('is_featured'),
            'is_published' => $request->boolean('is_published'),
        ]);
    }

    private function listing(Request $request, ?Product $editing = null): View
    {
        $q = trim((string) $request->query('q', ''));
        $term = '%'.$q.'%';

        $products = Product::query()
            ->when($q !== '', function (Builder $query) use ($term): void {
                $query->where(function (Builder $sub) use ($term): void {
                    $sub->whereLike('name', $term)
                        ->orWhereLike('business_unit', $term)
                        ->orWhereLike('description', $term);
                });
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(8)
            ->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'editing' => $editing,
            'q' => $q,
            'categories' => ProductCategory::cases(),
            'availabilities' => ProductAvailability::cases(),
        ]);
    }
}
