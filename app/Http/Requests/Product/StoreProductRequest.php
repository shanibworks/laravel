<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'              => ['required', 'string', 'max:255'],
            'description'       => ['nullable', 'string'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'price'             => ['required', 'numeric', 'min:0'],
            'compare_price'     => ['nullable', 'numeric', 'min:0', 'gt:price'],
            'cost_price'        => ['nullable', 'numeric', 'min:0'],
            'sku'               => ['nullable', 'string', 'max:100', 'unique:products,sku'],
            'stock_quantity'    => ['nullable', 'integer', 'min:0'],
            'low_stock_threshold' => ['nullable', 'integer', 'min:0'],
            'category_id'       => ['nullable', 'integer', 'exists:categories,id'],
            'images'            => ['nullable', 'array'],
            'images.*'          => ['image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
            'attributes'        => ['nullable', 'json'],
            'is_active'         => ['nullable', 'boolean'],
            'is_featured'       => ['nullable', 'boolean'],
            'weight'            => ['nullable', 'numeric', 'min:0'],
            'width'             => ['nullable', 'numeric', 'min:0'],
            'height'            => ['nullable', 'numeric', 'min:0'],
            'length'            => ['nullable', 'numeric', 'min:0'],
        ];
    }
}