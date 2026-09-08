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
        Schema::create('inventory_batches', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('stock_in_item_id')
                ->nullable()
                ->constrained('stock_in_items')
                ->nullOnDelete();
            $table->date('received_date');
            $table->string('batch_number')->nullable();

            $table->decimal('unit_cost', 12, 4);
            $table->decimal('quantity_received', 12, 4);
            $table->decimal('quantity_remaining', 12, 4);

            $table->foreignId('supplier_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->date('expiration_date')->nullable();
            $table->string('purchase_reference')->nullable();

            $table->string('status')->default('active');

            $table->timestamps();

            $table->index([
                'product_id',
                'quantity_remaining'
            ]);

            $table->index([ 
                'product_id',
                'received_date'
            ]);

            $table->unique([
                'product_id',
                'batch_number'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_batches');
    }
};
