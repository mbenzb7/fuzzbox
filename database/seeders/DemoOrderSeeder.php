<?php

namespace Database\Seeders;

use App\Models\Figure;
use App\Models\Order;
use Illuminate\Database\Seeder;

class DemoOrderSeeder extends Seeder
{
    public function run(): void
    {
        $figures = Figure::where('price', '>', 0)->get();

        $statuses = ['pending', 'paid', 'shipped', 'completed', 'completed', 'completed', 'cancelled'];

        for ($i = 0; $i < 40; $i++) {
            $createdAt = now()->subDays(rand(0, 13))->setTime(rand(9, 21), rand(0, 59));

            $order = Order::create([
                'customer_name'  => fake()->firstName(),
                'customer_phone' => '08' . rand(10000000, 99999999),
                'status'         => $statuses[array_rand($statuses)],
            ]);

            $total = 0;

            foreach ($figures->random(rand(1, 3)) as $figure) {
                $qty = rand(1, 3);

                $order->items()->create([
                    'figure_id' => $figure->id,
                    'name'      => $figure->name,
                    'price'     => $figure->price,
                    'quantity'  => $qty,
                ]);

                $total += $figure->price * $qty;
            }

            $order->total = $total;
            $order->created_at = $createdAt;
            $order->updated_at = $createdAt;
            $order->save();
        }
    }
}