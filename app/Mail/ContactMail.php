<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactMail extends Mailable
{
    use Queueable, SerializesModels;

    public $formData;

    /**
     * Create a new message instance.
     *
     * @param array $formData
     */
    public function __construct(array $formData)
    {
        $this->formData = $formData;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject($this->formData['subject'] ?? 'Contact Form Submission')
                    ->markdown('emails.contact')
                    ->with([
                        'name'    => $this->formData['name'] ?? '',
                        'email'   => $this->formData['email'] ?? '',
                        'subject' => $this->formData['subject'] ?? '',
                        'message' => $this->formData['message'] ?? '',
                    ]);
    }
}
