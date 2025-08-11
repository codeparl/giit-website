<?php

namespace App\custom\services;

use App\Models\Subscription;
use Illuminate\Support\Facades\Validator;

class SubscriptionService
{
    public function subscribe(array $data): array
    {
        // Validate email
        $validator = Validator::make($data, [
            'email' => 'required|email|max:255|unique:subscriptions,email'
        ]);

        if ($validator->fails()) {
            return ['success' => false, 'errors' => $validator->errors()];
        }

        // Save to DB
        Subscription::create(['email' => $data['email']]);

        return ['success' => true, 'message' => 'Thank you for subscribing!'];
    }
}
