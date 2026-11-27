<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DigitizingQuoteClientToSend extends Mailable
{
    use Queueable, SerializesModels;

    protected $digitizingQuoteSendToClient;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($digitizingQuoteSendToClient)
    {
        $this->digitizingQuoteSendToClient = $digitizingQuoteSendToClient;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
    
        return $this->view('email.digitizingQuoteClientToSend')

            ->subject('Well Come To Yourstitchart')
            ->cc('zubairmukhtar92@gmail.com')
            ->to($this->digitizingQuoteSendToClient['email'])
            ->with('digitizingQuoteSendToClient', $this->digitizingQuoteSendToClient);

    }
}
