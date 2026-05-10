<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RegRemateMailable extends Mailable
{
    use Queueable, SerializesModels;

    public $mailMessage; 
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($mailMessage)
    {
        $this->mailMessage = $mailMessage;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.regRemate')->subject('Registro Remate de Libros')->attachFromStorage('CARTA_COMPROMISO_2oREMATE_DE_LIBROS_2023.pdf');
    }
}
