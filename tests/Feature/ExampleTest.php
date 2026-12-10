<?php

test('หน้าแรกพาไปหน้าสินค้า', function () {
    $response = $this->get('/');

    $response->assertRedirect('/figures');
});