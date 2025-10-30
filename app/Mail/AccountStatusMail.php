<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AccountStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public $status; // approved, rejected, pending
    public $fullname;

    public function __construct($fullname, $status)
    {
        $this->fullname = $fullname;
        $this->status = $status;
    }

    public function build()
    {
        $subject = "Account Status Notification";

        return $this->subject($subject)
                    ->view('account_status'); // we will create this view
    }
}
