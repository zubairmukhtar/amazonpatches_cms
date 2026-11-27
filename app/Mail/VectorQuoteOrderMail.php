<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VectorQuoteOrderMail extends Mailable
{
    protected $vectorQuoteSendToClient;
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($vectorQuoteSendToClient)
    {
        $this->vectorQuoteSendToClient = $vectorQuoteSendToClient;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('email.vectorQuoteClientToSend')
        ->subject('Well Come To Yourstitchart')
       
        ->to($this->vectorQuoteSendToClient['email'])
        ->with('vectorQuoteSendToClient', $this->vectorQuoteSendToClient);
    }
}
