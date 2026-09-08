<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                'unique:products,name',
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
                'unique:products,sku',
            ],

            'barcode' => [
                'nullable',
                'string',
                'max:100',
                'unique:products,barcode',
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

            if ($ids->count() !== $ids->unique()->count()) {
                $validator->errors()->add(
                    'components',
                    'A component cannot be added more than once.'
                );
            }
        });
    }
}