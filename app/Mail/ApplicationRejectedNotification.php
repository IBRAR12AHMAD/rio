<?php

namespace App\Mail;

use App\Models\ApplicationForm;
use App\Models\ApprovalProcess;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ApplicationRejectedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $creator;   // applicant (student)
    public $application;
    public $reason;
    public $rejectedBy; // approver who rejected

    /**
     * Create a new message instance.
     */
    public function __construct(User $creator, ApplicationForm $application, $reason, User $rejectedBy)
    {
        $this->creator = $creator;
        $this->application = $application;
        $this->reason = $reason;
        $this->rejectedBy = $rejectedBy;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('❌ Your Application has been Rejected')
            ->view('emails.applicationrejected') // use view (since you’re using HTML, not Markdown)
            ->with([
                'creator' => $this->creator,
                'application' => $this->application,
                'reason' => $this->reason,
                'rejectedBy' => $this->rejectedBy,
            ]);
    }
}
