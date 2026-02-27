<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Attachment;

class PaymentMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public $new_eor;
    public $new_cedula;

    public function __construct($new_eor = null, $new_cedula = null)
    {
        //
        $this->new_eor   = $new_eor;     // may be a file path or null
        $this->new_cedula = $new_cedula;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Payment Confirmation',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.paymentConfirmation',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        // return [
        //     Attachment::fromPath(storage_path('app/private/Payments/1/eor.pdf'))
        //         ->as('PaymentReceipt.pdf')
        //         ->withMime('application/pdf'),
        // ];

        $attachments = [];

        if ($this->new_eor) {
            $attachments[] = Attachment::fromPath(storage_path('app/private/' . $this->new_eor['file_path'] . $this->new_eor['file_name']))
                ->as('paymentReceipt.pdf')
                ->withMime('application/pdf');
        }

        if ($this->new_cedula) {
            $attachments[] = Attachment::fromPath(storage_path('app/private/' . $this->new_cedula['file_path'] . $this->new_cedula['file_name']))
                ->as('Cedula.pdf')
                ->withMime('application/pdf');
        }

        return $attachments;
    }
}
