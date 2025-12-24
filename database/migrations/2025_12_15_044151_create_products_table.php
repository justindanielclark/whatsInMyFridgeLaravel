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
        Schema::create('products', function (Blueprint $table) {
            $table->uuid("id")->primary();
            $table->uuid("store_id");
            $table->uuid("product_type_id")->nullable();
            $table->string("name", 100);
            $table->integer("expires", false, true);
            $table->integer('add_to_shopping_list_if_under', false, true);
            $table->string('barcode_type', 10)->nullable();
            $table->string('barcode_value', 100)->nullable();
            $table->timestamps();
            // Constraints
            $table->foreign('store_id')->references('id')->on('stores')->cascadeOnDelete();
            $table->foreign('product_type_id')->references('id')->on('product_types')->nullOnDelete();
            $table->unique(['store_id', 'barcode_type', 'barcode_value'], 'products_barcode_unique_by_store');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
