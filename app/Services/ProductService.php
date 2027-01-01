<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

class ProductService
{
    public function getProductBySlug(string $slug): Product
    {
        return Product::query()->whereTranslation('slug', $slug)
            ->with([
                'media',
                'translations',
                'category.translations',
                'productVariants' => fn ($query) => $query->withAvailableStock(),
                'productVariants.attributeValues.attribute',
                'labels.translations',
            ])
            ->firstOrFail();
    }

    public function getRelatedProducts(Product $product): Collection
    {
        return $product->related()
            ->with(['mediaFiles', 'translations'])
            ->limit(4)
            ->get();
    }
}
