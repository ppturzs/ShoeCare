<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class PesananSelesai extends Notification
{
    public function __construct(public $order) {}

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Pesanan #' . $this->order->id . ' Sudah Selesai!')
            ->greeting('Halo, ' . $notifiable->name . '!')
            ->line('Pesanan kamu sudah selesai diproses.')
            ->line('Nomor pesanan: #' . $this->order->id)
            ->action('Lihat Pesanan', url('/orders/' . $this->order->id))
            ->line('Terima kasih sudah menggunakan layanan kami!');
    }
}