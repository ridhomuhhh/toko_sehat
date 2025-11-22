<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

// Import yang kita butuhkan
use App\Models\Order;
use Illuminate\Mail\Mailables\Attachment;
use Barryvdh\DomPDF\Facade\Pdf; // <-- Import PDF

class OrderConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    // Buat properti publik untuk menampung data pesanan
    public $order;

    /**
     * Create a new message instance.
     */
    public function __construct(Order $order)
    {
        // Terima data pesanan saat kelas ini dibuat
        $this->order = $order;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        // Atur subjek email
        return new Envelope(
            subject: 'Konfirmasi Pesanan Anda',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.order_confirmation', // Pastikan file view ini ada!
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        // 1. Load view 'pdf.invoice' dengan data pesanan
        $pdf = Pdf::loadView('pdf.invoice', ['order' => $this->order]);

        // 2. Buat attachment dari PDF
        return [
            Attachment::fromData(fn () => $pdf->output(), 'invoice.pdf')
                ->withMime('application/pdf'),
        ];
    }
}