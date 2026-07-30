<?php

namespace App\Notifications;

use App\Models\Event;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EventReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly Event $event, public readonly string $attendeeName)
    {
        //
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $startDate = $this->event->start_date ? $this->event->start_date->format('d M Y, H:i') : 'waktu yang ditentukan';

        return (new MailMessage)
            ->subject('Pengingat Acara: '.$this->event->name.' - Srawuna')
            ->greeting('Halo, '.$this->attendeeName.'!')
            ->line('Ini adalah pengingat bahwa acara "'.$this->event->name.'" akan segera berlangsung.')
            ->line('Waktu: '.$startDate.' WIB')
            ->line('Pastikan Anda telah menyiapkan tiket (QR Code) dari Ticket Wallet Anda untuk keperluan check-in.')
            ->action('Lihat Tiket', url('/wallet'))
            ->line('Kami tunggu kehadiran Anda!');
    }

    public function toArray(object $notifiable): array
    {
        return [];
    }
}
