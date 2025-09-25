<?php

namespace Database\Seeders;

use App\Models\Note;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Users
        $users = User::factory(10)->create();

        // Create a specific user for testing
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Create Products
        $products = Product::factory(50)->create();

        // Create Sales and Sale Items
        Sale::factory(20)->create()->each(function ($sale) use ($products) {
            $saleItems = SaleItem::factory()->count(fake()->numberBetween(1, 5))->make();
            $totalAmount = 0;

            foreach ($saleItems as $item) {
                $item->product_id = $products->random()->id;
                $item->price = $item->product->price;
                $sale->items()->save($item);
                $totalAmount += ($item->price * $item->quantity) - $item->discount;
            }

            $sale->total_amount = $totalAmount;
            $sale->save();
        });

        // Create Notes for Products
        Product::all()->each(function ($product) {
            $product->notes()->save(Note::factory()->make());
        });

        // Create Notes for Sales
        Sale::all()->each(function ($sale) {
            $sale->notes()->save(Note::factory()->make());
        });
    }
}
