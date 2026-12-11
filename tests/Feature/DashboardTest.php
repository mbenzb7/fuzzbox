<?php

use App\Models\Figure;
use App\Models\Order;
use App\Models\User;

function dashboardOrder(int $total, string $status = 'paid', ?string $itemName = null, int $qty = 1): Order
{
    $order = Order::create([
        'customer_name'  => 'Test',
        'customer_phone' => '0800000000',
        'status'         => $status,
        'total'          => $total,
    ]);

    $order->items()->create([
        'name'     => $itemName ?? 'Item',
        'price'    => intdiv($total, $qty),
        'quantity' => $qty,
    ]);

    return $order;
}

test('คนที่ไม่ได้ล็อกอินเข้า Dashboard ไม่ได้', function () {
    $this->get('/dashboard')->assertRedirect('/login');
});

test('พนักงานเข้า Dashboard ไม่ได้', function () {
    $this->actingAs(User::factory()->create())
        ->get('/dashboard')
        ->assertForbidden();
});

test('ยอดขายวันนี้ไม่นับออเดอร์ที่ยกเลิก', function () {
    dashboardOrder(100, 'paid');
    dashboardOrder(500, 'cancelled');

    $this->actingAs(User::factory()->owner()->create())
        ->get('/dashboard')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('stats.today_sales', 100)
            ->where('stats.today_orders', 1)
        );
});

test('กราฟมีครบ 7 วัน แม้วันที่ไม่มีออเดอร์', function () {
    dashboardOrder(100);

    $this->actingAs(User::factory()->owner()->create())
        ->get('/dashboard')
        ->assertInertia(fn ($page) => $page
            ->has('daily', 7)
            ->where('daily.6.sales', 100)
            ->where('daily.0.sales', 0)
        );
});

test('สินค้าขายดีเรียงตามจำนวนชิ้น', function () {
    dashboardOrder(60, 'paid', 'Pepsiman', 2);
    dashboardOrder(250, 'paid', 'Gundam', 5);

    $this->actingAs(User::factory()->owner()->create())
        ->get('/dashboard')
        ->assertInertia(fn ($page) => $page
            ->where('top.0.name', 'Gundam')
            ->where('top.1.name', 'Pepsiman')
        );
});

test('สินค้าใกล้หมดแสดงเฉพาะที่เหลือไม่เกิน 2', function () {
    Figure::factory()->create(['name' => 'Almost gone', 'stock' => 1]);
    Figure::factory()->create(['name' => 'Plenty', 'stock' => 10]);

    $this->actingAs(User::factory()->owner()->create())
        ->get('/dashboard')
        ->assertInertia(fn ($page) => $page
            ->has('low_stock', 1)
            ->where('low_stock.0.name', 'Almost gone')
        );
});