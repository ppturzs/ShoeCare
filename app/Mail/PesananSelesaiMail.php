<?php

namespace App\Mail;

use App\Models\Transaksi;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PesananSelesaiMail extends Mailable
{
    use Queueable, SerializesModels;

    public Transaksi $transaksi;

    public function __construct(Transaksi $transaksi)
    {
        $this->transaksi = $transaksi;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '✅ Pesanan #TRX-' . str_pad($this->transaksi->id_transaksi, 4, '0', STR_PAD_LEFT) . ' Selesai — ShoeCare',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.pesanan-selesai',
        );
    }
}