<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VectorClientToSendOrderMail extends Mailable
{
    use Queueable, SerializesModels;
    protected $sendToClientVector;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($sendToClientVector)
    {
        $this->sendToClientVector = $sendToClientVector;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('email.vectorClientToSend')
            ->subject('Well Come To Yourstitchart')
           
            ->to($this->sendToClientVector['email'])
            ->with('sendToClientVector', $this->sendToClientVector);
    }
}
