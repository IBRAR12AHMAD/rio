<?php

namespace App\Mail;

use App\Models\ApplicationForm;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ApplicationAddedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $creator;
    public $application;

    public function __construct(User $creator, ApplicationForm $application)
    {
        $this->creator = $creator;
        $this->application = $application;
    }

    public function build()
    {
        return $this->subject('Your Application Has Been Forwarded')
            ->markdown('emails.applicationadded');
    }
}
