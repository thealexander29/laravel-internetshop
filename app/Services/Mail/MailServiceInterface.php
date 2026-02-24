<?php

namespace App\Services\Mail;

use App\Models\Mail;

interface MailServiceInterface
{
    public function storeMail(array $data): Mail|false;

    public function updateMail(array $data): bool;

    public function deleteMail(): bool;

    public function sendMails(): bool;

    public function canEdit(): bool;
}
