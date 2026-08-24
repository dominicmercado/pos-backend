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
        Schema::create('product_selling_units', function (Blueprint $table) {
            $table->id();
             $table->foreignId('product_id')->constrained('products');
            $table->string('display_name');
            $table->string('unit');
            $table->decimal('conversion_qty', 0, 2);
            $table->decimal('price', 10, 2)->unsigned()->default(0);
            $table->string('sku')->unique()->nullable();
            $table->string('barcode')->unique()->nullable();
            $table->boolean('is_base_unit');
            $table->unique(['product_id', 'display_name', 'conversion_qty']);
            $table->boolean('is_active')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_selling_units');
    }
};
