<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::query()
            ->with('category');

        if ($request->filled('search')) {
            $search = $request->search;

            $products->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('barcode', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $products->whereHas('category', function ($query) use ($request) {
                $query->where('name', $request->category);
            });
        }

   

        return $products->paginate(20);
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
        $product = DB::transaction(function () use ($request) {

            // Create the main product
            $product = Product::create([
                'name' => $request->name,
                'slug' => Str::slug($request->name),
                'category_id' => $request->category_id,
                'sku' => $request->sku,
                'barcode' => $request->barcode,
                'price' => $request->price,
                'product_type' => $request->product_type,
                'reorder_level' => $request->reorder_level,
            ]);

            // Create components only for composite products
            if ($request->product_type === 'composite') {
                foreach ($request->components as $component) {
                    $product->components()->create([
                        'component_product_id' => $component['component_product_id'],

                        'quantity' => $component['quantity'],
                    ]);
                }
            }

            return $product;
        });

        return response()->json([
            'message' => 'Product created successfully.',
            'data' => $product->load('components'),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        $product->load([
            'category',
            'components',
        ]);
 
        return response()->json([
            'success' => true,
            'data' => $product,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        UpdateProductRequest $request,
        Product $product
    ): JsonResponse {
        $validated = $request->validated();

        return DB::transaction(function () use ($request, $product) {

            $product->update([
                'name' => $request->name,
                'category_id' => $request->category_id,
                'sku' => $request->sku,
                'barcode' => $request->barcode,
                'price' => $request->price,
                'product_type' => $request->product_type,
                'reorder_level' => $request->reorder_level,
            ]);

            /*
             * Only composite products need components.
             */
            if ($request->product_type === 'composite') {

                $product->components()->delete();

                foreach ($request->components as $component) {
                    $product->components()->create([
                        'component_product_id' => $component['component_product_id'],
                        'quantity' => $component['quantity'],
                    ]);
                }
            } else {
                /*
                 * If product was changed from composite
                 * back to standard, remove its components.
                 */
                $product->components()->delete();
            }

            return response()->json([
                'message' => 'Product updated successfully.',
                'data' => $product->load('components'),
            ]);
        });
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
