<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                  => $this->id,
            'name'                => $this->name,
            'slug'                => $this->slug,
            'description'         => $this->description,
            'short_description'   => $this->short_description,
            'price'               => (float) $this->price,
            'compare_price'       => $this->compare_price ? (float) $this->compare_price : null,
            'discounted_price'    => $this->discounted_price,
            'discount_percentage' => $this->discount_percentage,
            'sku'                 => $this->sku,
            'stock_quantity'      => $this->stock_quantity,
            'in_stock'            => $this->isInStock(),
            'is_low_stock'        => $this->isLowStock(),
            'category'            => new CategoryResource($this->whenLoaded('category')),
            'category_id'         => $this->category_id,
            'image'               => $this->images ? asset('storage/' . $this->images[0]) : null,
            'gallery'             => $this->images ? array_map(fn($img) => asset('storage/' . $img), $this->images) : [],
            'attributes'          => $this->attributes,
            'is_active'           => $this->is_active,
            'is_featured'         => $this->is_featured,
            'weight'              => $this->weight ? (float) $this->weight : null,
            'dimensions'          => $this->width && $this->height && $this->length
                ? ['width' => (float) $this->width, 'height' => (float) $this->height, 'length' => (float) $this->length]
                : null,
            'created_at'          => $this->created_at,
            'updated_at'          => $this->updated_at,
        ];
    }
}