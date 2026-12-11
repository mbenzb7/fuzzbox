<?php

use App\Models\Figure;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

// ───────── ล็อกอิน ─────────

test('API ล็อกอินแล้วได้ token', function () {
    $user = User::factory()->create(['password' => 'secret123']);

    $this->postJson('/api/login', ['email' => $user->email, 'password' => 'secret123'])
        ->assertOk()
        ->assertJsonStructure(['token', 'user' => ['name', 'role']]);
});

test('API รหัสผิดได้ 401', function () {
    $user = User::factory()->create(['password' => 'secret123']);

    $this->postJson('/api/login', ['email' => $user->email, 'password' => 'wrong'])
        ->assertUnauthorized();
});

test('API /me ไม่ส่งอีเมลออกไป', function () {
    Sanctum::actingAs(User::factory()->create());

    $this->getJson('/api/me')
        ->assertOk()
        ->assertJsonMissingPath('email');
});

// ───────── สิทธิ์ ─────────

test('ไม่มี token เพิ่มสินค้าไม่ได้', function () {
    $this->postJson('/api/figures', ['name' => 'X', 'price' => 10, 'stock' => 1])
        ->assertUnauthorized();

    $this->assertDatabaseCount('figures', 0);
});

test('พนักงานเพิ่มสินค้าผ่าน API ได้', function () {
    Sanctum::actingAs(User::factory()->create());

    $this->postJson('/api/figures', ['name' => 'Pepsi Pepsiman', 'price' => 30, 'stock' => 18])
        ->assertCreated()
        ->assertJsonPath('data.name', 'Pepsi Pepsiman');

    $this->assertDatabaseHas('figures', ['name' => 'Pepsi Pepsiman']);
});

test('API ข้อมูลผิดได้ 422 พร้อมข้อความภาษาไทย', function () {
    Sanctum::actingAs(User::factory()->create());

    $this->postJson('/api/figures', [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name' => 'กรุณากรอกชื่อสินค้า']);
});

test('พนักงานลบสินค้าผ่าน API ไม่ได้', function () {
    Sanctum::actingAs(User::factory()->create());
    $figure = Figure::factory()->create();

    $this->deleteJson("/api/figures/{$figure->id}")->assertForbidden();

    $this->assertModelExists($figure);
});

test('เจ้าของลบสินค้าผ่าน API ได้', function () {
    Sanctum::actingAs(User::factory()->owner()->create());
    $figure = Figure::factory()->create();

    $this->deleteJson("/api/figures/{$figure->id}")->assertNoContent();

    $this->assertModelMissing($figure);
});