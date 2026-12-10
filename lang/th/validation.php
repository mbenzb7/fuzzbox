<?php

return [
    'required' => 'กรุณากรอก:attribute',
    'integer'  => ':attribute ต้องเป็นตัวเลขจำนวนเต็ม',
    'email'    => 'รูปแบบ:attributeไม่ถูกต้อง',

    'min' => [
        'numeric' => ':attribute ต้องไม่น้อยกว่า :min',
        'string'  => ':attribute ต้องมีอย่างน้อย :min ตัวอักษร',
    ],

    'max' => [
        'numeric' => ':attribute ต้องไม่เกิน :max',
        'string'  => ':attribute ต้องไม่เกิน :max ตัวอักษร',
    ],

    'attributes' => [
        'name'     => 'ชื่อสินค้า',
        'price'    => 'ราคา',
        'stock'    => 'สต็อก',
        'email'    => 'อีเมล',
        'password' => 'รหัสผ่าน',
    ],
];