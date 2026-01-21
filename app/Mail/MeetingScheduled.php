<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MeetingScheduled extends Mailable
{
    use Queueable, SerializesModels;
    public $event;
    public $type; // "student" or "interviewer"
    /**
     * Create a new message instance.
     */

    public function __construct($event, $type = 'student')
    {
        $this->event = $event;
        $this->type = $type;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Meeting Scheduled',
        );
    }
    public function build()
    {
        $view = $this->type === 'interviewer'
            ? 'emails.meeting_interviewer'
            : 'emails.meeting_student';

        return $this->subject('Interview Scheduled')
            ->view($view)
            ->with([
                'eventTitle' => $this->event->getSummary(),
                'eventLink'  => $this->event->getHangoutLink(),
                'startTime'  => $this->event->getStart()->getDateTime(),
                'endTime'    => $this->event->getEnd()->getDateTime(),
            ]);
    }
    /**
     * Get the message content definition.
     */
    // public function content(): Content
    // {
    //     return new Content(
    //         view: 'emails.meeting_scheduled',
    //     );
    // }
    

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
