<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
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
        $product = $this->route('product');

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('products', 'name')
                    ->ignore($product->id),
            ],

            'base_unit' => [
                'required',
                'string',
                'max:100',
            ],

            'category_id' => [
                'nullable',
                'exists:categories,id',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'reorder_level' => [
                'nullable',
                'integer',
                'min:0',
            ],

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
                'max:100',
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

            /*
             * Exactly one base selling unit
             */
            $baseUnits = collect($sellingUnits)
                ->where('is_base_unit', true);

            if ($baseUnits->count() !== 1) {
                $validator->errors()->add(
                    'selling_units',
                    'Exactly one base selling unit is required.'
                );

                return;
            }

            $baseUnit = $baseUnits->first();

            /*
             * Base selling unit must match product base unit
             */
            if (($baseUnit['unit'] ?? null) !== $this->input('base_unit')) {
                $validator->errors()->add(
                    'selling_units',
                    'The base selling unit must match the product base unit.'
                );
            }

            /*
             * Prevent duplicate unit + conversion quantity
             */
            $duplicates = collect($sellingUnits)
                ->map(function ($unit) {
                    return ($unit['unit'] ?? '')
                        . ':'
                        . ($unit['conversion_qty'] ?? '');
                })
                ->duplicates();

            if ($duplicates->isNotEmpty()) {
                $validator->errors()->add(
                    'selling_units',
                    'Duplicate selling units with the same unit and conversion quantity are not allowed.'
                );
            }

            /*
             * Prevent duplicate barcodes inside the submitted array
             */
            $barcodes = collect($sellingUnits)
                ->pluck('barcode')
                ->filter();

            if ($barcodes->duplicates()->isNotEmpty()) {
                $validator->errors()->add(
                    'selling_units',
                    'Duplicate barcodes are not allowed.'
                );
            }

            /*
             * Make sure the existing base unit cannot be changed
             * to a different selling unit.
             */
            $product = $this->route('product');

            $existingBaseUnit = $product->sellingUnits()
                ->where('is_base_unit', true)
                ->first();

            if ($existingBaseUnit) {
                $submittedBaseUnit = collect($sellingUnits)
                    ->firstWhere('is_base_unit', true);

                if (
                    !$submittedBaseUnit ||
                    !empty($submittedBaseUnit['id']) &&
                    (int) $submittedBaseUnit['id'] !== $existingBaseUnit->id
                ) {
                    $validator->errors()->add(
                        'selling_units',
                        'The existing base selling unit cannot be replaced.'
                    );
                }
            }
        });
    }
}