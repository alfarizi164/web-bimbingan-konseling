<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public $otp;

    public function __construct($otp)
    {
        $this->otp = $otp;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Kode Verifikasi Akun (OTP)',
        );
    }

    public function content(): Content
    {
        // Kita pakai view inline sederhana biar tidak perlu buat file blade baru
        return new Content(
            htmlString: '
                <h1>Verifikasi Akun Anda</h1>
                <p>Halo,</p>
                <p>Berikut adalah kode OTP untuk verifikasi pendaftaran akun Anda:</p>
                <h2 style="font-size: 32px; color: blue;">'. $this->otp .'</h2>
                <p>Kode ini berlaku selama 10 menit.</p>
            ',
        );
    }
}