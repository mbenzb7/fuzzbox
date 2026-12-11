<?php

use App\Models\Figure;

test('API ส่งรายการสินค้าหน้าละ 12 ชิ้น', function () {
    Figure::factory()->count(15)->create();

    $this->getJson('/api/figures')
        ->assertOk()
        ->assertJsonCount(12, 'data')
        ->assertJsonPath('meta.total', 15);
});

test('API ไม่ส่งข้อมูลภายในออกไป', function () {
    $figure = Figure::factory()->create(['shopee_id' => 'SECRET123']);

    $this->getJson("/api/figures/{$figure->id}")
        ->assertOk()
        ->assertJsonMissingPath('data.shopee_id')
        ->assertJsonMissingPath('data.created_at');
});

test('API บอกว่ามีของหรือไม่', function () {
    $figure = Figure::factory()->create(['stock' => 0]);

    $this->getJson("/api/figures/{$figure->id}")
        ->assertJsonPath('data.in_stock', false);
});

test('API สินค้าที่ไม่มีอยู่ได้ 404', function () {
    $this->getJson('/api/figures/999')->assertNotFound();
});