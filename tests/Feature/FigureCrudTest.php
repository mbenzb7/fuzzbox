<?php

use App\Models\Figure;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
});

// ───────── เพิ่ม (Create) ─────────

test('เพิ่มสินค้าได้', function () {
    $this->actingAs($this->user)
        ->post('/figures', [
            'name'  => 'Pepsi Pepsiman Caps',
            'price' => 30,
            'stock' => 18,
        ])
        ->assertRedirect('/figures');

    $this->assertDatabaseHas('figures', [
        'name'  => 'Pepsi Pepsiman Caps',
        'price' => 30,
    ]);
});

test('ไม่กรอกข้อมูล บันทึกไม่ได้ และขึ้น error ภาษาไทย', function () {
    $this->actingAs($this->user)
        ->post('/figures', [])
        ->assertSessionHasErrors([
            'name'  => 'กรุณากรอกชื่อสินค้า',
            'price' => 'กรุณากรอกราคา',
        ]);

    $this->assertDatabaseCount('figures', 0);
});

test('ราคา 0 บันทึกไม่ได้', function () {
    $this->actingAs($this->user)
        ->post('/figures', ['name' => 'ทดสอบ', 'price' => 0, 'stock' => 1])
        ->assertSessionHasErrors('price');
});

test('สต็อกติดลบ บันทึกไม่ได้', function () {
    $this->actingAs($this->user)
        ->post('/figures', ['name' => 'ทดสอบ', 'price' => 100, 'stock' => -5])
        ->assertSessionHasErrors('stock');
});

// ───────── แก้ไข (Update) ─────────

test('แก้ไขสินค้าได้', function () {
    $figure = Figure::factory()->create(['stock' => 10]);

    $this->actingAs($this->user)
        ->put("/figures/{$figure->id}", [
            'name'  => $figure->name,
            'price' => $figure->price,
            'stock' => 9,
        ])
        ->assertRedirect("/figures/{$figure->id}");

    expect($figure->fresh()->stock)->toBe(9);
});

// ───────── ลบ (Delete) ─────────

test('ลบสินค้าได้', function () {
    $figure = Figure::factory()->create();

    $this->actingAs($this->user)
        ->delete("/figures/{$figure->id}")
        ->assertRedirect('/figures');

    $this->assertModelMissing($figure);
});

test('ลบสินค้าแล้ว ตัวเลือกถูกลบตามไปด้วย', function () {
    $figure = Figure::factory()->create();
    $figure->variations()->create(['name' => 'Set No.3', 'price' => 458, 'stock' => 1]);
    $figure->variations()->create(['name' => 'Set No.5', 'price' => 458, 'stock' => 2]);

    $this->actingAs($this->user)->delete("/figures/{$figure->id}");

    $this->assertDatabaseCount('variations', 0);
});

// ───────── ความปลอดภัย ─────────

test('คนที่ไม่ได้ล็อกอิน ลบสินค้าไม่ได้', function () {
    $figure = Figure::factory()->create();

    $this->delete("/figures/{$figure->id}")
        ->assertRedirect('/login');

    $this->assertModelExists($figure);
});

test('คนที่ไม่ได้ล็อกอิน แก้ไขสินค้าไม่ได้', function () {
    $figure = Figure::factory()->create(['price' => 100]);

    $this->put("/figures/{$figure->id}", [
        'name'  => 'โดนแก้',
        'price' => 1,
        'stock' => 0,
    ])->assertRedirect('/login');

    expect($figure->fresh()->price)->toBe(100);
});