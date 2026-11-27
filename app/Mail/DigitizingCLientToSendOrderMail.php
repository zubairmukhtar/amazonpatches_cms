<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DigitizingCLientToSendOrderMail extends Mailable
{
    use Queueable, SerializesModels;
    protected $sendToClient;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($sendToClient)
    {
        $this->sendToClient = $sendToClient;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('email.digitizingClientToSendOrder')
            ->subject('Well Come To Yourstitchart')
           
            ->to($this->sendToClient['email'])
            ->with('sendToClient', $this->sendToClient);
    }
}
