<?php

use App\Models\Figure;
use App\Models\Order;
use App\Models\User;
use App\Notifications\LowStockAlert;
use App\Notifications\NewOrderPlaced;
use Illuminate\Support\Facades\Notification;

function buy(Figure $figure, int $qty = 1)
{
    return test()->post('/orders', [
        'customer_name'  => 'มิว',
        'customer_phone' => '0812345678',
        'items'          => [['figure_id' => $figure->id, 'quantity' => $qty]],
    ]);
}

// ───────── ออเดอร์ใหม่ ─────────

test('สั่งซื้อแล้วแจ้งเจ้าของ แต่ไม่แจ้งพนักงาน', function () {
    Notification::fake();
    $owner = User::factory()->owner()->create();
    $staff = User::factory()->create();

    buy(Figure::factory()->create(['stock' => 10]));

    Notification::assertSentTo($owner, NewOrderPlaced::class,
        fn ($notification) => $notification->order->is(Order::first())
    );
    Notification::assertNotSentTo($staff, NewOrderPlaced::class);
});

test('สั่งซื้อไม่สำเร็จ ไม่มีแจ้งเตือน', function () {
    Notification::fake();
    User::factory()->owner()->create();

    buy(Figure::factory()->create(['stock' => 1]), 5);

    Notification::assertNothingSent();
});

// ───────── ใกล้หมด ─────────

test('สต็อกข้ามเส้นใกล้หมด แจ้งเจ้าของ', function () {
    Notification::fake();
    $owner = User::factory()->owner()->create();

    buy(Figure::factory()->create(['stock' => 3]));

    Notification::assertSentTo($owner, LowStockAlert::class);
});

test('สต็อกยังเหลือเยอะ ไม่แจ้งใกล้หมด', function () {
    Notification::fake();
    $owner = User::factory()->owner()->create();

    buy(Figure::factory()->create(['stock' => 10]));

    Notification::assertNotSentTo($owner, LowStockAlert::class);
});

test('ใกล้หมดอยู่แล้ว ไม่แจ้งซ้ำ', function () {
    Notification::fake();
    $owner = User::factory()->owner()->create();

    buy(Figure::factory()->create(['stock' => 2]));

    Notification::assertNotSentTo($owner, LowStockAlert::class);
});

// ───────── กระดิ่ง ─────────

test('กดแจ้งเตือนแล้วเป็นอ่านแล้ว และพาไปหน้าที่เกี่ยวข้อง', function () {
    $owner = User::factory()->owner()->create();
    $figure = Figure::factory()->create(['stock' => 1]);
    $owner->notify(new LowStockAlert($figure));

    $notification = $owner->notifications()->first();

    $this->actingAs($owner)
        ->post("/notifications/{$notification->id}")
        ->assertRedirect("/figures/{$figure->id}");

    expect($notification->fresh()->read_at)->not->toBeNull();
});

test('เปิดแจ้งเตือนของคนอื่นไม่ได้', function () {
    $owner = User::factory()->owner()->create();
    $other = User::factory()->create();
    $owner->notify(new LowStockAlert(Figure::factory()->create()));

    $notification = $owner->notifications()->first();

    $this->actingAs($other)
        ->post("/notifications/{$notification->id}")
        ->assertNotFound();

    expect($notification->fresh()->read_at)->toBeNull();
});