<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Supports both:
        // PUT /products/{product}
        // and route model binding.
        $product = $this->route('product');

        $productId = $product instanceof Product
            ? $product->id
            : $product;

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('products', 'name')
                    ->ignore($productId),
            ],

            'category_id' => [
                'nullable',
                'integer',
                'exists:categories,id',
            ],

            'sku' => [
                'required',
                'string',
                'max:100',
                Rule::unique('products', 'sku')
                    ->ignore($productId),
            ],

            'barcode' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('products', 'barcode')
                    ->ignore($productId),
            ],

            'price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'product_type' => [
                'required',
                Rule::in([
                    'standard',
                    'composite',
                ]),
            ],

            'reorder_level' => [
                'required',
                'numeric',
                'min:0',
            ],

            /*
             * Components are only required for composite products.
             */
            'components' => [
                'required_if:product_type,composite',
                'array',
            ],

            'components.*.component_product_id' => [
                'required_if:product_type,composite',
                'integer',
                'exists:products,id',
            ],

            'components.*.quantity' => [
                'required_if:product_type,composite',
                'numeric',
                'gt:0',
            ],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($this->product_type !== 'composite') {
                return;
            }

            $components = $this->input('components', []);

            $ids = collect($components)
                ->pluck('component_product_id');

            /*
             * Prevent the same component from being
             * added more than once.
             */
            if ($ids->count() !== $ids->unique()->count()) {
                $validator->errors()->add(
                    'components',
                    'A component cannot be added more than once.'
                );
            }

            /*
             * Prevent a product from being a component
             * of itself.
             */
            $product = $this->route('product');

            $productId = $product instanceof Product
                ? $product->id
                : $product;

            if ($productId && $ids->contains((int) $productId)) {
                $validator->errors()->add(
                    'components',
                    'A product cannot be a component of itself.'
                );
            }
        });
    }
}