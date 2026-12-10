<?php

use App\Models\Figure;
use Inertia\Testing\AssertableInertia as Assert;

test('ทุกคนเปิดหน้ารวมสินค้าได้', function () {
    $this->get('/figures')->assertOk();
});

test('คนที่ไม่ได้ล็อกอิน เข้าหน้าเพิ่มสินค้าไม่ได้', function () {
    $this->get('/figures/create')->assertRedirect('/login');
});

test('สินค้าที่ไม่มีอยู่ ได้ 404', function () {
    $this->get('/figures/999')->assertNotFound();
});

test('หน้ารวมแสดงสินค้าจากฐานข้อมูล', function () {
    Figure::factory()->count(3)->create();

    $this->get('/figures')
        ->assertInertia(fn (Assert $page) => $page
            ->component('Figures/Index')
            ->has('figures.data', 3)
        );
});

test('แบ่งหน้าละ 12 ชิ้น', function () {
    Figure::factory()->count(15)->create();

    $this->get('/figures')
        ->assertInertia(fn (Assert $page) => $page
            ->has('figures.data', 12)
            ->where('figures.total', 15)
        );
});

test('ค้นหาสินค้าจากชื่อได้', function () {
    Figure::factory()->create(['name' => 'Pepsi Gundam']);
    Figure::factory()->create(['name' => 'Star Wars Box Set']);

    $this->get('/figures?search=Pepsi')
        ->assertInertia(fn (Assert $page) => $page
            ->has('figures.data', 1)
            ->where('figures.data.0.name', 'Pepsi Gundam')
        );
});