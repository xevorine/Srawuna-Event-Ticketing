<?php

namespace App\Notifications;

use App\Models\Refund;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RefundRequestedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly Refund $refund, public readonly string $role = 'buyer')
    {
        // $role can be 'buyer' or 'organizer'
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $amount = number_format($this->refund->amount, 0, ',', '.');
        $eventName = $this->refund->order->event->name;

        $message = (new MailMessage)
            ->subject('Permintaan Refund Diterima - '.$eventName)
            ->greeting('Halo, '.$notifiable->name.'!');

        if ($this->role === 'organizer') {
            $message->line('Terdapat permintaan refund baru untuk acara "'.$eventName.'".')
                ->line('Order: '.$this->refund->order->order_number)
                ->line('Jumlah: Rp'.$amount)
                ->line('Alasan: '.$this->refund->reason)
                ->action('Tinjau Refund', url('/organizer/events/'.$this->refund->order->event_id.'/operations?tab=refunds'));
        } else {
            $message->line('Permintaan refund Anda untuk pesanan pada acara "'.$eventName.'" telah kami terima dan sedang ditinjau.')
                ->line('Order: '.$this->refund->order->order_number)
                ->line('Jumlah: Rp'.$amount)
                ->line('Alasan: '.$this->refund->reason)
                ->line('Kami akan menginformasikan kembali jika proses tinjauan sudah selesai.');
        }

        return $message->line('Terima kasih!');
    }

    public function toArray(object $notifiable): array
    {
        return [];
    }
}
