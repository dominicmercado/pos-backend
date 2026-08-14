<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;

use Illuminate\Support\Facades\DB;
use App\Models\ProductSellingUnit;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with('category')->withCount('sellingUnits')->paginate(10);

        return response()->json($products);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $product = DB::transaction(function () use ($validated) {

            $product = Product::create([
                'name' => $validated['name'],
                'category_id' => $validated['category_id'] ?? null,
                'base_unit' => $validated['base_unit'],
                'description' => $validated['description'] ?? null,
                'reorder_level' => $validated['reorder_level'],
            ]);

            foreach ($validated['selling_units'] as $sellingUnit) {
                ProductSellingUnit::create([
                    'product_id' => $product->id,
                    'display_name' => $sellingUnit['display_name'],
                    'unit' => $sellingUnit['unit'],
                    'conversion_qty' => $sellingUnit['conversion_qty'],
                    'price' => $sellingUnit['price'],
                    'sku' => $sellingUnit['sku'] ?? null,
                    'barcode' => $sellingUnit['barcode'] ?? null,
                    'is_base_unit' => $sellingUnit['is_base_unit'],
                ]);
            }

            return $product;
        });

        return response()->json([
            'success' => true,
            'message' => 'Product created successfully.',
            'data' => $product->load('sellingUnits'),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $product)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        if ($product->delete()) {
            return response()->json([
                'message' => 'Product deleted succesfully',
            ]);
        }

    }
}
