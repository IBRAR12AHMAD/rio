<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CreatedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $application;

    public function __construct($user, $application)
    {
        $this->user = $user;
        $this->application = $application;
    }

    public function build()
    {
        return $this->subject('Application Submitted')
            ->view('emails.creatednotification')
            ->with([
                'name' => $this->user->name,
                'user' => $this->user->name,
                'creationDate' => now()->format('d-m-Y H:i'),
                'application' => $this->application,
            ]);
    }
}
