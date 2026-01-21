<?php

namespace App\Mail;

use App\Models\User;
use App\Models\ApplicationForm;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ApplicationUpdatedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $application;
    public $initiator;

    public function __construct(User $user, ApplicationForm $application, User $initiator)
    {
        $this->user = $user;
        $this->application = $application;
        $this->initiator = $initiator;
    }

    public function build()
    {
        return $this->subject('Application Updated | Riphah International University')
            ->view('emails.applicationsupdated')
            ->with([
                'user' => $this->user,
                'application' => $this->application,
                'initiator' => $this->initiator,
                'ctaUrl' => route('login'),
            ]);
    }
}

