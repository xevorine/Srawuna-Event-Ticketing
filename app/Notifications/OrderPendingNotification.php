<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderPendingNotification extends Notification implements ShouldQueue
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
        $amount = number_format($this->order->total_amount, 0, ',', '.');

        return (new MailMessage)
            ->subject('Selesaikan Pembayaran Anda - '.$this->order->event->title)
            ->greeting('Halo, '.$notifiable->name.'!')
            ->line('Anda memiliki tagihan sebesar Rp'.$amount.' yang menunggu pembayaran untuk acara "'.$this->order->event->title.'".')
            ->line('Silakan selesaikan pembayaran Anda sebelum '.$this->order->expires_at->format('d M Y, H:i').' WIB.')
            ->action('Bayar Sekarang', url('/checkout/'.$this->order->public_id))
            ->line('Terima kasih telah menggunakan Srawuna!');
    }

    public function toArray(object $notifiable): array
    {
        return [];
    }
}
