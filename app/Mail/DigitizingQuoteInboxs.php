<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DigitizingQuoteInboxs extends Mailable
{
    use Queueable, SerializesModels;
    protected $digitizingQuoteInbox;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($digitizingQuoteInbox)
    {
        $this->digitizingQuoteInbox = $digitizingQuoteInbox;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
    
        return $this->view('email.digitizingQuoteInbox')

            ->subject('Well Come To Yourstitchart')
            ->cc('zubairmukhtar92@gmail.com')
            ->to($this->digitizingQuoteInbox['email'])
            ->with('digitizingQuoteInbox', $this->digitizingQuoteInbox);

    }
}
