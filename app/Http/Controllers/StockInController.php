<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStockInRequest;
use App\Http\Requests\UpdateStockInRequest;
use App\Models\StockIn;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;
use App\Models\InventoryBatch;
use App\Models\Product;
use App\Models\InventoryMovement;

class StockInController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
    public function store(StoreStockInRequest $request): JsonResponse
    {
        $stockIn = DB::transaction(function () use ($request) {

            $totalCost = collect($request->items)
                ->sum(function ($item) {
                    return $item['quantity'] * $item['unit_cost'];
                });

            $stockIn = StockIn::create([
                'reference_number' => $request->reference_number,
                'supplier_id' => $request->supplier_id,
                'received_date' => $request->received_date,
                'total_cost' => $totalCost,
                'remarks' => $request->remarks,
                'created_by' => Auth::id()
            ]);

            foreach ($request->items as $item) {

                $lineTotal =
                    $item['quantity'] * $item['unit_cost'];

                /*
                 * Create stock-in item
                 */
                $stockInItem = $stockIn->items()->create([
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_cost' => $item['unit_cost'],
                    'total_cost' => $lineTotal,
                ]);

                /*
                 * Create inventory batch
                 */
                $batch = InventoryBatch::create([
                    'product_id' => $item['product_id'],
                    'stock_in_item_id' => $stockInItem->id,
                    'quantity_received' => $item['quantity'],
                    'quantity_remaining' => $item['quantity'],
                    'unit_cost' => $item['unit_cost'],
                    'received_date' => $request->received_date,
                ]);

                /*
                 * Update current product stock
                 */
                $product = Product::lockForUpdate()
                    ->findOrFail($item['product_id']);

                $product->increment(
                    'stock',
                    $item['quantity']
                );

                /*
                 * Record stock movement
                 */
                InventoryMovement::create([
                    'product_id' => $product->id,
                    'inventory_batch_id' => $batch->id,
                    'type' => 'STOCK_IN',
                    'quantity' => $item['quantity'],
                    'unit_cost' => $item['unit_cost'],
                    'balance_after' => $product->stock,
                    'reference_type' => StockIn::class,
                    'reference_id' => $stockIn->id,
                    'created_by' => Auth::id(),
                ]);
            }

            return $stockIn;
        });

        return response()->json([
            'message' => 'Stock-in created successfully.',
            'data' => $stockIn->load([
                'supplier',
                'items.product',
                'items.inventoryBatch',
            ]),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(StockIn $stockIn)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(StockIn $stockIn)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStockInRequest $request, StockIn $stockIn)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StockIn $stockIn)
    {
        //
    }
}
