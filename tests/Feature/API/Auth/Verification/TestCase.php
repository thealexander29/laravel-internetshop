<?php

namespace Tests\Feature\API\Auth\Verification;

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Tests\Feature\API\Auth\TestCase as AuthTestCase;

class TestCase extends AuthTestCase
{
    protected const NOTICE_URI = '/api/email/verify';
    protected const VERIFY_URI_TEMPLATE = '/api/email/verify/{id}/{hash}?{params}';
    protected const SEND_URI = '/api/email/verification-notification';

    protected function getNoticeUri(): string
    {
        return self::NOTICE_URI;
    }

    protected function getVerifyUri(int|string $id, string $hash, string $params = ''): string
    {
        return str_replace(['{id}', '{hash}', '{params}'], [$id, $hash, $params], self::VERIFY_URI_TEMPLATE);
    }

    protected function getSendUri(): string
    {
        return self::SEND_URI;
    }

    protected function getVerifyUriParams(User $user): string
    {
        $uri = $this->getUserVerifyUri($user);
        $uriParts = explode('?', $uri);
        return $uriParts[1] ?? '';
    }

    protected function getUserVerifyUri(User $user): string
    {
        $notification = new VerifyEmail();
        $mail = $notification->toMail($user);
        return $mail->actionUrl;
    }
}
