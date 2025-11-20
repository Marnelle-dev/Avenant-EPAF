<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\URL;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Contracts\Queue\ShouldQueue;

class ResetPasswordMail extends Mailable //implements ShouldQueue
{
    use Queueable, SerializesModels;
    
    public $resetUrl;
    //public $user;
    //public $token;

    /**
     * Create a new message instance.
     *
     * @param  \App\User  $user
     * @param  string  $token
     * @return void
     */
    public function __construct($resetUrl)
    {
        //$this->user = $user;
        //$this->token = $token;
         $this->resetUrl = $resetUrl;
    }

    /**
     * Build the message.
     *
     * @return $this
     */

public function build()
    {
        return $this->subject('Réinitialisation du mot de passe')
                    ->markdown('emails.reset-password')
                    ->with([
                        'resetUrl' => $this->resetUrl,
                    ]);
    }

}

