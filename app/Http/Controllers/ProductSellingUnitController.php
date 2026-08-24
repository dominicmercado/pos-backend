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
        $sellingUnits = ProductSellingUnit::with('product')
            ->orderBy('name')
            ->get();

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
