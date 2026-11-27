<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PatchOrderMail extends Mailable
{
    use Queueable, SerializesModels;
     protected $patchesInbox;
   
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($patchesInbox)
    {
        $this->patchesInbox = $patchesInbox;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('email.patchesOrder')
            ->subject('Well Come To Yourstitchart')
           
            ->to($this->patchesInbox['email'])
            ->with('patchesInbox', $this->patchesInbox);
    }
}
