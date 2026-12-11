<?php

use App\Models\Figure;
use App\Models\Order;
use App\Models\User;

// ตัวช่วย: สร้างออเดอร์ที่ซื้อสินค้า $figure ไป $qty ชิ้น (ตัดสต็อกแล้ว)
function placeOrder(Figure $figure, int $qty, string $status = 'pending'): Order
{
    $order = Order::create([
        'customer_name'  => 'Test',
        'customer_phone' => '0800000000',
        'status'         => $status,
        'total'          => $figure->price * $qty,
    ]);

    $order->items()->create([
        'figure_id' => $figure->id,
        'name'      => $figure->name,
        'price'     => $figure->price,
        'quantity'  => $qty,
    ]);

    $figure->decrement('stock', $qty);

    return $order;
}

// ───────── สั่งซื้อ ─────────

test('สั่งซื้อสำเร็จ ตัดสต็อก และเก็บสำเนาราคา', function () {
    $figure = Figure::factory()->create(['price' => 30, 'stock' => 5]);

    $this->post('/orders', [
        'customer_name'  => 'มิว',
        'customer_phone' => '0812345678',
        'items'          => [['figure_id' => $figure->id, 'quantity' => 2]],
    ])->assertRedirect('/figures')
      ->assertSessionHas('success');

    expect($figure->fresh()->stock)->toBe(3);

    $order = Order::first();
    expect($order->total)->toBe(60);
    expect($order->items->first()->price)->toBe(30);
});

test('ไม่เชื่อราคาที่ส่งมาจากเบราว์เซอร์', function () {
    $figure = Figure::factory()->create(['price' => 30, 'stock' => 5]);

    $this->post('/orders', [
        'customer_name'  => 'มิว',
        'customer_phone' => '0812345678',
        'items'          => [['figure_id' => $figure->id, 'quantity' => 2, 'price' => 1]],
    ]);

    expect(Order::first()->total)->toBe(60);
});

test('สต็อกไม่พอ ย้อนกลับทั้งหมด', function () {
    $plenty = Figure::factory()->create(['stock' => 10]);
    $scarce = Figure::factory()->create(['stock' => 1]);

    $this->post('/orders', [
        'customer_name'  => 'มิว',
        'customer_phone' => '0812345678',
        'items'          => [
            ['figure_id' => $plenty->id, 'quantity' => 2],
            ['figure_id' => $scarce->id, 'quantity' => 5],
        ],
    ])->assertSessionHasErrors('items');

    expect($plenty->fresh()->stock)->toBe(10);
    $this->assertDatabaseCount('orders', 0);
    $this->assertDatabaseCount('order_items', 0);
});

test('ตะกร้าว่างสั่งไม่ได้', function () {
    $this->post('/orders', [
        'customer_name'  => 'มิว',
        'customer_phone' => '0812345678',
        'items'          => [],
    ])->assertSessionHasErrors('items');
});

test('สินค้าที่ไม่มีอยู่สั่งไม่ได้', function () {
    $this->post('/orders', [
        'customer_name'  => 'มิว',
        'customer_phone' => '0812345678',
        'items'          => [['figure_id' => 999, 'quantity' => 1]],
    ])->assertSessionHasErrors('items.0.figure_id');
});

test('ราคาในออเดอร์ไม่เปลี่ยนตามราคาสินค้าใหม่', function () {
    $figure = Figure::factory()->create(['price' => 30, 'stock' => 5]);
    $order = placeOrder($figure, 2);

    $figure->update(['price' => 50]);

    expect($order->items()->first()->price)->toBe(30);
    expect($order->fresh()->total)->toBe(60);
});

// ───────── หลังร้าน ─────────

test('คนที่ไม่ได้ล็อกอินดูออเดอร์ไม่ได้', function () {
    $this->get('/orders')->assertRedirect('/login');
});

test('พนักงานเปลี่ยนสถานะได้', function () {
    $staff = User::factory()->create();
    $order = placeOrder(Figure::factory()->create(['stock' => 5]), 1);

    $this->actingAs($staff)
        ->patch("/orders/{$order->id}/status", ['status' => 'paid'])
        ->assertRedirect();

    expect($order->fresh()->status)->toBe('paid');
});

test('พนักงานยกเลิกออเดอร์ไม่ได้', function () {
    $staff = User::factory()->create();
    $figure = Figure::factory()->create(['stock' => 5]);
    $order = placeOrder($figure, 2);

    $this->actingAs($staff)
        ->patch("/orders/{$order->id}/status", ['status' => 'cancelled'])
        ->assertForbidden();

    expect($order->fresh()->status)->toBe('pending');
    expect($figure->fresh()->stock)->toBe(3);
});

test('เจ้าของยกเลิกออเดอร์แล้วคืนสต็อก', function () {
    $owner = User::factory()->owner()->create();
    $figure = Figure::factory()->create(['stock' => 5]);
    $order = placeOrder($figure, 2);

    expect($figure->fresh()->stock)->toBe(3);

    $this->actingAs($owner)
        ->patch("/orders/{$order->id}/status", ['status' => 'cancelled']);

    expect($order->fresh()->status)->toBe('cancelled');
    expect($figure->fresh()->stock)->toBe(5);
});

test('ออเดอร์ที่ยกเลิกแล้วเปลี่ยนสถานะไม่ได้', function () {
    $owner = User::factory()->owner()->create();
    $order = placeOrder(Figure::factory()->create(['stock' => 5]), 1, 'cancelled');

    $this->actingAs($owner)
        ->patch("/orders/{$order->id}/status", ['status' => 'paid'])
        ->assertForbidden();
});

test('สถานะที่ไม่มีในระบบใช้ไม่ได้', function () {
    $owner = User::factory()->owner()->create();
    $order = placeOrder(Figure::factory()->create(['stock' => 5]), 1);

    $this->actingAs($owner)
        ->patch("/orders/{$order->id}/status", ['status' => 'hacked'])
        ->assertSessionHasErrors('status');

    expect($order->fresh()->status)->toBe('pending');
});