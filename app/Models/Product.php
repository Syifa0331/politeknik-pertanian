<?php

namespace App\Models;

use App\Enums\ProductAvailability;
use App\Enums\ProductCategory;
use App\Models\Concerns\HasImageUrl;
use App\Models\Concerns\HasUniqueSlug;
use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory, HasImageUrl, HasUniqueSlug;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'business_unit',
        'category',
        'description',
        'price',
        'unit',
        'availability',
        'image',
        'whatsapp_number',
        'is_featured',
        'is_published',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'category' => ProductCategory::class,
            'availability' => ProductAvailability::class,
            'price' => 'integer',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeInCategory(Builder $query, ProductCategory|string $category): Builder
    {
        $value = $category instanceof ProductCategory ? $category->value : $category;

        return $query->where('category', $value);
    }

    public function priceLabel(): Attribute
    {
        return Attribute::get(
            fn (): string => 'Rp '.number_format((int) $this->price, 0, ',', '.')
        );
    }

    public function priceUnit(): Attribute
    {
        return Attribute::get(
            fn (): string => $this->price_label.' / '.$this->unit
        );
    }

    public function categoryLabel(): Attribute
    {
        return Attribute::get(
            fn (): string => $this->category instanceof ProductCategory
                ? $this->category->label()
                : ucfirst((string) $this->category)
        );
    }

    public function availabilityLabel(): Attribute
    {
        return Attribute::get(
            fn (): string => $this->availability instanceof ProductAvailability
                ? $this->availability->label()
                : ucfirst((string) $this->availability)
        );
    }

    /**
     * Tautan WhatsApp resmi dengan pesan berisi nama produk.
     */
    public function whatsappUrl(): Attribute
    {
        return Attribute::get(function (): string {
            $number = preg_replace('/\D+/', '', (string) $this->whatsapp_number) ?: '';
            $message = "Halo, saya ingin memesan {$this->name} ({$this->unit}) dari {$this->business_unit}. Apakah produk tersedia?";

            return 'https://wa.me/'.$number.'?text='.rawurlencode($message);
        });
    }
}
