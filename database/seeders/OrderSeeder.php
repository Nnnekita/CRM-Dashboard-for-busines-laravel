<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $products = Product::all();
        $statuses = ['pending', 'processing', 'completed', 'cancelled'];

        for ($i = 0; $i < 50; $i++) {
            $user = $users->random();
            $product = $products->random();
            $quantity = rand(1, 5);
            $status = $statuses[array_rand($statuses)];

            Order::create([
                'user_id' => $user->id,
                'product_id' => $product->id,
                'order_number' => 'ORD-' . str_pad($i + 1, 5, '0', STR_PAD_LEFT),
                'quantity' => $quantity,
                'total_price' => $product->price * $quantity,
                'status' => $status,
                'created_at' => now()->subDays(rand(0, 90)),
                'updated_at' => now()->subDays(rand(0, 90)),
            ]);
        }
    }
}
