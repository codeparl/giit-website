<?php

namespace App\custom\services;

use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;
use Illuminate\Support\Facades\Validator;

class ContactFormService
{
    /**
     * Handle contact form submission
     */
    public function handle(array $formData): array
    {
        // Step 1: Validate form data
        $validator = Validator::make($formData, [
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        if ($validator->fails()) {
            return [
                'success' => false,
                'errors'  => $validator->errors()
            ];
        }

        // Step 2: Send email to admin
        Mail::to(config('mail.from.address'))
            ->send(new ContactMail($formData));

        return [
            'success' => true,
            'message' => 'Your message has been sent successfully!'
        ];
    }
}
