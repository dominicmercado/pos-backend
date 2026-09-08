<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sale_item_costs', function (Blueprint $table) {
             $table->id();

            $table->foreignId('sale_item_id')
                ->constrained('sale_items')
                ->cascadeOnDelete();

            $table->foreignId('inventory_batch_id')
                ->constrained('inventory_batches')
                ->restrictOnDelete();

            $table->decimal('quantity', 14, 3);

            $table->decimal('unit_cost', 12, 4);

            $table->decimal('total_cost', 14, 4);

            $table->timestamps();

            $table->index([
                'sale_item_id',
                'inventory_batch_id'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sale_item_costs');
    }
};
