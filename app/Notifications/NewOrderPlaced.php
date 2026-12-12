<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;

class NewOrderPlaced extends Notification implements ShouldQueue{
    use Queueable;

    public function __construct(public Order $order)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $order = $this->order;

        return (new MailMessage)
            ->subject("🧾 ออเดอร์ใหม่ #{$order->id} · ฿" . number_format($order->total))
            ->greeting("สวัสดีคุณ {$notifiable->name}")
            ->line("มีออเดอร์ใหม่จากคุณ {$order->customer_name} ({$order->customer_phone})")
            ->line('ยอดรวม ฿' . number_format($order->total) . ' · ' . $order->items()->count() . ' รายการ')
            ->action('ดูออเดอร์', url("/orders/{$order->id}"))
            ->line('อย่าลืมติดต่อลูกค้าเพื่อยืนยันการชำระเงินนะ');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'message' => "ออเดอร์ใหม่ #{$this->order->id} จากคุณ {$this->order->customer_name} · ฿" . number_format($this->order->total),
            'url'     => "/orders/{$this->order->id}",
        ];
    }
}