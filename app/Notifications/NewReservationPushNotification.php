<?php

namespace App\Notifications;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use NotificationChannels\WebPush\WebPushChannel;
use NotificationChannels\WebPush\WebPushMessage;

class NewReservationPushNotification extends Notification
{
    use Queueable;

    public function __construct(public Reservation $reservation) {}

    public function via($notifiable): array
    {
        return [WebPushChannel::class];
    }

    public function toWebPush($notifiable, $notification): WebPushMessage
    {
        return (new WebPushMessage)
            ->title('Reservasi Baru Masuk!')
            ->icon('/favicon.ico')
            ->body("Kode: {$this->reservation->kode_booking} - {$this->reservation->nama} (DP Belum Bayar)")
            ->data([
                'url' => url('/admin/dashboard'), // sesuaikan dengan route daftar reservasi kamu
            ])
            ->options(['TTL' => 60]);
    }
}