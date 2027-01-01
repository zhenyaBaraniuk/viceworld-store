<?php

namespace App\Data\ProductVariant;

use App\Data\AttributeValue\AttributeValueData;
use App\Models\ProductVariant;
use Spatie\LaravelData\Data;

class ProductVariantData extends Data
{
    public function __construct(
        public string $id,
        public ?string $price,
        public bool $is_available,
        /** @var AttributeValueData[] */
        public array $attribute_values,
    ) {}

    public static function fromModel(ProductVariant $variant): self
    {
        return new self(
            id: $variant->id,
            price: $variant->price,
            is_available: $variant->is_active && $variant->available_stock > 0,
            attribute_values: $variant->attributeValues
                ->map(fn ($attributeValue) => AttributeValueData::fromModel($attributeValue))
                ->all(),
        );
    }
}
