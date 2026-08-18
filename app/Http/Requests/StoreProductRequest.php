<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:products',
            'base_unit' => 'required|string|max:100',
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
            'reorder_level' => 'nullable|integer|min:0',
            'selling_units' => [
                'required',
                'array',
                'min:1',
            ],

            'selling_units.*.unit' => [
                'required',
                'string',
                'max:100',
            ],

            'selling_units.*.display_name' => [
                'required',
                'string',
                'max:100',
            ],

            'selling_units.*.conversion_qty' => [
                'required',
                'numeric',
                'gt:0',
            ],

            'selling_units.*.price' => [
                'required',
                'numeric',
                'gte:0',
            ],

            'selling_units.*.sku' => [
                'nullable',
                'string',
                'max:100',
            ],

            'selling_units.*.barcode' => [
                'nullable',
                'string',
                'distinct',
                'max:100',
                'unique:product_selling_units,barcode',
            ],

            'selling_units.*.is_base_unit' => [
                'required',
                'boolean',
            ],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $sellingUnits = $this->input('selling_units', []);

            $baseUnits = collect($sellingUnits)
                ->where('is_base_unit', true);

            // Exactly one base selling unit
            if ($baseUnits->count() !== 1) {
                $validator->errors()->add(
                    'selling_units',
                    'Exactly one base selling unit is required.'
                );

                return;
            }

            $baseUnit = $baseUnits->first();

            // Base selling unit must match product base unit
            if ($baseUnit['unit'] !== $this->input('base_unit')) {
                $validator->errors()->add(
                    'selling_units',
                    'The base selling unit must match the product base unit.'
                );
            }

            // Prevent duplicate unit + conversion quantity
            $duplicates = collect($sellingUnits)
                ->map(function ($unit) {
                    return ($unit['unit'] ?? '').':'.($unit['conversion_qty'] ?? '');
                })
                ->duplicates();

            if ($duplicates->isNotEmpty()) {
                $validator->errors()->add(
                    'selling_units',
                    'Duplicate selling units with the same unit and conversion quantity are not allowed.'
                );
            }
        });
    }
}
