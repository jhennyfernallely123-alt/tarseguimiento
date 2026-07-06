<?php

namespace App\Services;

use App\Actions\SendContactNotification;
use App\Interfaces\ContactRepositoryInterface;
use Illuminate\Support\Facades\Log;

class ContactService
{
    public function __construct(
        private ContactRepositoryInterface $contactRepository,
        private SendContactNotification $sendContactNotification,
    ) {}

    public function processContact(array $data): void
    {
        // Store contact
        $this->contactRepository->create($data);

        // Send notification
        $this->sendContactNotification->execute($data);

        Log::info('Contact form submitted', ['email' => $data['email'] ?? 'unknown']);
    }
}
