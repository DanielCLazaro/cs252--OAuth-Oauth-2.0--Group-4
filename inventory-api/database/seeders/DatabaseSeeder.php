<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@inventory.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Create regular users (100)
        User::factory()->count(99)->create(['role' => 'user']);

        // Create 10 categories
        $categories = [
            'Electronics', 'Office Supplies', 'Furniture',
            'Clothing', 'Food & Beverage', 'Tools',
            'Medical', 'Sports', 'Automotive', 'Books',
        ];
        foreach ($categories as $cat) {
            Category::create(['name' => $cat, 'description' => "Items in $cat category"]);
        }

        // Create 20 suppliers
        $suppliers = [];
        for ($i = 1; $i <= 20; $i++) {
            $suppliers[] = Supplier::create([
                'name'    => "Supplier $i",
                'email'   => "supplier$i@example.com",
                'phone'   => "09" . rand(100000000, 999999999),
                'address' => "Address $i, Calamba, Laguna",
            ]);
        }

        // Create 100 products
        $products = [];
        $categoryIds  = Category::pluck('id')->toArray();
        $supplierIds  = array_column($suppliers, 'id');

        for ($i = 1; $i <= 100; $i++) {
            $products[] = Product::create([
                'name'        => "Product $i",
                'sku'         => 'SKU-' . str_pad($i, 5, '0', STR_PAD_LEFT),
                'description' => "Description for Product $i",
                'price'       => rand(50, 5000) + (rand(0, 99) / 100),
                'category_id' => $categoryIds[array_rand($categoryIds)],
                'supplier_id' => $supplierIds[array_rand($supplierIds)],
            ]);
        }

        // Create 900+ inventory records
        $userIds    = User::pluck('id')->toArray();
        $types      = ['in', 'out', 'adjustment'];
        $productIds = array_column($products, 'id');

        for ($i = 0; $i < 900; $i++) {
            Inventory::create([
                'product_id' => $productIds[array_rand($productIds)],
                'user_id'    => $userIds[array_rand($userIds)],
                'quantity'   => rand(1, 500),
                'type'       => $types[array_rand($types)],
                'notes'      => 'Auto-generated inventory record #' . ($i + 1),
            ]);
        }
    }
}