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

            $table->string('batch_number')->nullable();

            $table->date('received_at');

            $table->date('expiration_date')->nullable();

            $table->decimal('unit_cost', 12, 4);

            $table->decimal('quantity', 12, 4);

            $table->decimal('remaining_quantity', 12, 4);

            $table->foreignId('supplier_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->string('purchase_reference')->nullable();

            $table->string('status')->default('active');

            $table->timestamps();

            $table->index([
                'product_id',
                'status',
            ]);

            $table->index([
                'product_id',
                'expiration_date',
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
