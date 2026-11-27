<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PatchesClientToSendOrderMail extends Mailable
{
    use Queueable, SerializesModels;
    protected $patchSendToClient;
   
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($patchSendToClient)
    {
        $this->patchSendToClient = $patchSendToClient;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('email.patchesClientToSend')
            ->subject('Well Come To Yourstitchart')
           
            ->to($this->patchSendToClient['email'])
            ->with('patchSendToClient', $this->patchSendToClient);
    }
}
