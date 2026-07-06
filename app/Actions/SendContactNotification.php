<?php

namespace App\Actions;

use Illuminate\Support\Facades\Log;

class SendContactNotification
{
    public function execute(array $data): void
    {
        try {
            // TODO: Implementar envío de email cuando se configure
            // Mail::to(config('app.admin_email'))->send(new ContactNotification($data));

            Log::info('Contact notification received', [
                'to' => config('mail.from.address', 'admin@tarseguimiento.com'),
                'from' => $data['email'] ?? 'unknown',
                'name' => $data['name'] ?? 'unknown',
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send contact notification: ' . $e->getMessage());
        }
    }
}
