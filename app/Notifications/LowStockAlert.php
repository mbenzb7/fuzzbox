<?php

namespace App\Notifications;

use App\Models\Figure;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class LowStockAlert extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Figure $figure)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'message' => "⚠️ {$this->figure->name} เหลือ {$this->figure->stock} ชิ้น ควรสั่งเพิ่ม",
            'url'     => "/figures/{$this->figure->id}",
        ];
    }
}