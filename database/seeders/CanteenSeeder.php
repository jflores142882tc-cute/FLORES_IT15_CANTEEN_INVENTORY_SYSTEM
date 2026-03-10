<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;

class CanteenSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Sample Suppliers
        $supplierA = Supplier::create([
            'supplier_code' => 'SUP-001',
            'supplier_name' => 'Fresh Breads Co.',
            'contact_email' => 'sales@freshbreads.com',
            'contact_number' => '09123456789'
        ]);

        $supplierB = Supplier::create([
            'supplier_code' => 'SUP-002',
            'supplier_name' => 'Elite Beverages',
            'contact_email' => 'orders@elitebev.com',
            'contact_number' => '09987654321'
        ]);

        // 2. Create Sample Products
        $product1 = Product::create([
            'product_code' => 'PROD-COKE',
            'product_name' => 'Coca-Cola 500ml',
            'price' => 25.00,
            'current_stock' => 50
        ]);

        $product2 = Product::create([
            'product_code' => 'PROD-BUN',
            'product_name' => 'Cheese Bun',
            'price' => 12.00,
            'current_stock' => 30
        ]);

        // 3. Link them in the Pivot Table (Stock Entries)
        $product1->suppliers()->attach($supplierB->id, [
            'quantity' => 50,
            'delivery_reference' => 'DEL-1001',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $product2->suppliers()->attach($supplierA->id, [
            'quantity' => 30,
            'delivery_reference' => 'DEL-2002',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}