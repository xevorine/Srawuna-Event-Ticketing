<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderExpiredNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly Order $order)
    {
        //
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Waktu Pembayaran Habis - '.$this->order->event->name)
            ->greeting('Halo, '.$notifiable->name.'!')
            ->line('Pesanan Anda untuk acara "'.$this->order->event->name.'" telah kedaluwarsa karena melewati batas waktu pembayaran.')
            ->line('Jika Anda masih ingin mengikuti acara ini, silakan membuat pesanan baru.')
            ->action('Lihat Event Lain', url('/'))
            ->line('Terima kasih!');
    }

    public function toArray(object $notifiable): array
    {
        return [];
    }
}
