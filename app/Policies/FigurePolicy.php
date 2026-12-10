<?php

namespace App\Policies;

use App\Models\Figure;
use App\Models\User;

class FigurePolicy
{
    // เพิ่มสินค้า: พนักงานและเจ้าของ
    public function create(User $user): bool
    {
        return true;
    }

    // แก้ไขสินค้า: พนักงานและเจ้าของ
    public function update(User $user, Figure $figure): bool
    {
        return true;
    }

    // ลบสินค้า: เจ้าของเท่านั้น
    public function delete(User $user, Figure $figure): bool
    {
        return $user->isOwner();
    }
}