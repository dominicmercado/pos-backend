<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStockInRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'reference_number' => [
                'required',
                'string',
                'max:255',
                'unique:stock_ins,reference_number',
            ],

            'supplier_id' => [
                'nullable',
                'integer',
                'exists:suppliers,id',
            ],

            'received_date' => [
                'required',
                'date',
            ],

            'remarks' => [
                'nullable',
                'string',
            ],

            'items' => [
                'required',
                'array',
                'min:1',
            ],

            'items.*.product_id' => [
                'required',
                'integer',
                'exists:products,id',
            ],

            'items.*.quantity' => [
                'required',
                'numeric',
                'gt:0',
            ],

            'items.*.unit_cost' => [
                'required',
                'numeric',
                'gte:0',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'reference_number.required' =>
                'Reference number is required.',

            'reference_number.unique' =>
                'Reference number already exists.',

            'supplier_id.exists' =>
                'The selected supplier does not exist.',

            'received_date.required' =>
                'Received date is required.',

            'received_date.date' =>
                'Received date must be a valid date.',

            'items.required' =>
                'Please add at least one product.',

            'items.min' =>
                'Please add at least one product.',

            'items.*.product_id.required' =>
                'Please select a product.',

            'items.*.product_id.exists' =>
                'The selected product does not exist.',

            'items.*.quantity.required' =>
                'Quantity is required.',

            'items.*.quantity.numeric' =>
                'Quantity must be a number.',

            'items.*.quantity.gt' =>
                'Quantity must be greater than zero.',

            'items.*.unit_cost.required' =>
                'Unit cost is required.',

            'items.*.unit_cost.numeric' =>
                'Unit cost must be a number.',

            'items.*.unit_cost.gte' =>
                'Unit cost cannot be negative.',
        ];
    }
}