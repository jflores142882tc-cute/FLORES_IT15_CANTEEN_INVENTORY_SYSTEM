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
            $table->id();
            
            // 1. Foreign Key Relationship
            // onDelete('cascade') ensures that if a supplier is deleted, 
            // their products are wiped automatically.
            $table->foreignId('supplier_id')
                  ->constrained()
                  ->onDelete('cascade');

            // 2. Product Details
            $table->string('product_code')->unique(); // Unique barcode/SKU
            $table->string('product_name');
            
            // 3. Stock & Pricing
            // decimal(10,2) allows up to 99,999,999.99
            $table->decimal('price', 10, 2)->default(0.00);
            $table->integer('quantity')->default(0); 

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Dropping the table automatically removes the foreign key constraints
        Schema::dropIfExists('products');
    }
};