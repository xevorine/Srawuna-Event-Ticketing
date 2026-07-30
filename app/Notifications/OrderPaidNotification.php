<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderPaidNotification extends Notification implements ShouldQueue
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
            ->subject('Tiket Anda Telah Terbit - '.$this->order->event->name)
            ->greeting('Halo, '.$notifiable->name.'!')
            ->line('Pembayaran untuk pesanan Anda pada acara "'.$this->order->event->name.'" telah berhasil diterima.')
            ->line('Tiket Anda kini sudah tersedia di Ticket Wallet Anda. Harap tunjukkan kode QR pada tiket saat hari H.')
            ->action('Lihat Tiket', url('/wallet'))
            ->line('Terima kasih telah menggunakan Srawuna!');
    }

    public function toArray(object $notifiable): array
    {
        return [];
    }
}
