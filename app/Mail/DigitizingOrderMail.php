<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;


class DigitizingOrderMail extends Mailable
{
    use Queueable, SerializesModels;
    protected $digitzingInbox;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($digitzingInbox)
    {
        $this->digitzingInbox = $digitzingInbox;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
    
        return $this->view('email.digitizingOrder')

            ->subject('Well Come To Yourstitchart')
            ->cc('zubairmukhtar92@gmail.com')
            ->to($this->digitzingInbox['email'])
            ->with('digitzingInbox', $this->digitzingInbox);

    }
}
