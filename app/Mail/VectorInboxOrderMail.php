<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VectorInboxOrderMail extends Mailable
{
    use Queueable, SerializesModels;

    protected $vectorInboxOrder;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($vectorInboxOrder)
    {
        $this->vectorInboxOrder = $vectorInboxOrder;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('email.vectorInboxOrder')
            ->subject('Well Come To Yourstitchart')
           
            ->to($this->vectorInboxOrder['email'])
            ->with('vectorInboxOrder', $this->vectorInboxOrder);
    }
}
