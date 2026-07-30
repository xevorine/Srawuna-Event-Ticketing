<?php

namespace App\Notifications;

use App\Enums\RefundStatus;
use App\Models\Refund;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RefundReviewedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly Refund $refund)
    {
        //
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $amount = number_format($this->refund->amount, 0, ',', '.');
        $eventName = $this->refund->order->event->name;
        $statusStr = $this->refund->status === RefundStatus::Approved ? 'Disetujui' : 'Ditolak';

        $message = (new MailMessage)
            ->subject('Status Refund Anda: '.$statusStr.' - '.$eventName)
            ->greeting('Halo, '.$notifiable->name.'!')
            ->line('Permintaan refund Anda untuk pesanan pada acara "'.$eventName.'" telah selesai ditinjau.')
            ->line('Status saat ini: **'.$statusStr.'**')
            ->line('Jumlah Refund: Rp'.$amount);

        if ($this->refund->status === RefundStatus::Rejected && ! empty($this->refund->reject_reason)) {
            $message->line('Alasan Penolakan: '.$this->refund->reject_reason);
        } elseif ($this->refund->status === RefundStatus::Approved) {
            $message->line('Dana sedang diproses untuk dikembalikan ke rekening/metode pembayaran awal Anda.');
        }

        $message->action('Lihat Detail', url('/wallet/orders/'.$this->refund->order->public_id));

        return $message->line('Terima kasih!');
    }

    public function toArray(object $notifiable): array
    {
        return [];
    }
}
