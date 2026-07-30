<?php

namespace App\Notifications;

use App\Models\ReportExport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ExportCompletedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly ReportExport $export)
    {
        //
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        // Link bisa jadi link sementara jika disupport, atau link download via dashboard
        $downloadUrl = url('/api/organizer/exports/'.$this->export->public_id.'/download');

        return (new MailMessage)
            ->subject('Ekspor Data Laporan Selesai - Srawuna')
            ->greeting('Halo, '.$notifiable->name.'!')
            ->line('Proses ekspor data laporan yang Anda minta telah selesai.')
            ->line('Tipe Laporan: '.ucfirst($this->export->report_type->value))
            ->line('Jumlah Baris: '.number_format($this->export->row_count, 0, ',', '.'))
            ->action('Unduh File', $downloadUrl)
            ->line('File ekspor ini hanya dapat diunduh dalam waktu 24 jam ke depan.')
            ->line('Terima kasih!');
    }

    public function toArray(object $notifiable): array
    {
        return [];
    }
}
