<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ApprovalRequestNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $approver;
    public $application;

    public function __construct($approver, $application)
    {
        $this->approver = $approver;
        $this->application = $application;
    }

    public function build()
    {
        return $this->subject('Application Approval Request')
            ->view('emails.approvalnotification')
            ->with([
                'approver' => $this->approver,
                'application' => $this->application,
            ]);
    }
}
