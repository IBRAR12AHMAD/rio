<?php

namespace App\Mail;

use App\Models\User;
use App\Models\ApplicationForm;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AllApprovalRequestNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $creator;
    public $applicationform;

    /**
     * Create a new message instance.
     */
    public function __construct(User $creator, ApplicationForm $applicationform)
    {
        $this->creator = $creator;
        $this->applicationform = $applicationform;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Your Application Has Been Fully Approved')
                    ->view('emails.allapprovalrequest');
    }
}
