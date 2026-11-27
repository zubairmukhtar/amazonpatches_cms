<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VectorOrderMail extends Mailable
{
    use Queueable, SerializesModels;

    protected $vectorInbox;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($vectorInbox)
    {
        $this->vectorInbox = $vectorInbox;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('email.vectorOrder')
            ->subject('Well Come To Yourstitchart')
           
            ->to($this->vectorInbox['email'])
            ->with('vectorInbox', $this->vectorInbox);
    }
}
