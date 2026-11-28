<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class Notif extends Mailable
{
    use Queueable, SerializesModels;

    public $mess;
    public $title;

    public function __construct($message, $title)
    {
        $this->mess = $message;
        $this->title = $title;
    }

    public function build()
    {
        return $this->subject($this->title)
            ->view('emails.notify')
            ->with([
                'mess' => $this->mess,
                'title' => $this->title,
            ])
            ->withSymfonyMessage(function ($message) {
                $message->getHeaders()->addTextHeader(
                    'Content-Type',
                    'text/html; charset=UTF-8'
                );
            });
    }
}