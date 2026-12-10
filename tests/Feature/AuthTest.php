<?php

use App\Models\User;

test('ล็อกอินด้วยรหัสผ่านที่ถูกต้องได้', function () {
    $user = User::factory()->create(['password' => 'secret123']);

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'secret123',
    ])->assertRedirect('/figures');

    $this->assertAuthenticatedAs($user);
});

test('รหัสผ่านผิด ล็อกอินไม่ได้', function () {
    $user = User::factory()->create(['password' => 'secret123']);

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('ล็อกอินแล้วเปิดหน้าเพิ่มสินค้าได้', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/figures/create')
        ->assertOk();
});

test('ออกจากระบบได้', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post('/logout')
        ->assertRedirect('/figures');

    $this->assertGuest();
});

test('ทุกหน้าส่งชื่อและตำแหน่งของผู้ใช้ที่ล็อกอิน', function () {
    $owner = User::factory()->owner()->create(['name' => 'Benz']);

    $this->actingAs($owner)
        ->get('/figures')
        ->assertInertia(fn ($page) => $page
            ->where('auth.user.name', 'Benz')
            ->where('auth.user.role', 'owner')
        );
});