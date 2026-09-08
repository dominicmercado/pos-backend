<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductSellingUnitRequest;
use App\Http\Requests\UpdateProductSellingUnitRequest;
use App\Models\ProductSellingUnit;

class ProductSellingUnitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $sellingUnits = ProductSellingUnit::query()
        ->with('product:id,name')
        ->select([
            'id',
            'product_id',
            'unit',
            'display_name',
            'conversion_qty',
            'sku',
            'barcode',
            'price',
        ])
        ->orderBy('display_name')
        ->get()
        ->map(function ($unit) {
            return [
                'id' => $unit->id,
                'product_id' => $unit->product_id,
                'product_name' => $unit->product->name,
                'unit' => $unit->unit,
                'display_name' => $unit->display_name,
                'conversion_qty' => $unit->conversion_qty,
                'sku' => $unit->sku,
                'barcode' => $unit->barcode,
                'price' => $unit->price,
            ];
        });

    return response()->json([
        'success' => true,
        'data' => $sellingUnits,
    ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductSellingUnitRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(ProductSellingUnit $productSellingUnit)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProductSellingUnit $productSellingUnit)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductSellingUnitRequest $request, ProductSellingUnit $productSellingUnit)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProductSellingUnit $productSellingUnit)
    {
        //
    }
}
