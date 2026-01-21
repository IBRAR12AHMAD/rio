<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PasswordReset extends Mailable
{
    use Queueable, SerializesModels;
    public $resetCode;
    public $resetPasswordUrl;

    /**
     * Create a new message instance.
     */
    public function __construct($resetCode, $resetPasswordUrl)
    {
        $this->resetCode = $resetCode;
        $this->resetPasswordUrl = $resetPasswordUrl;
    }
    public function build()
    {
        return $this->from('qbs@riphah.edu.pk', 'RIO')
                    ->subject('Password Reset Code')
                    ->view('emails.forgot_password');
    }
    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Password Reset Request',
        );
    }

    /**
     * Get the message content definition.
     */

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
