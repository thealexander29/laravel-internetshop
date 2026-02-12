<?php

namespace App\Services\Mail;

use App\Models\Mail;
use App\Services\BaseService;
use Exception;
use Illuminate\Support\Facades\DB;

class MailService extends BaseService implements MailServiceInterface
{
    private ?Mail $mail = null;

    public function __construct(?Mail $mail = null)
    {
        if ($mail) {
            $this->setMail($mail);
        }
    }

    private function getMail(): ?Mail
    {
        return $this->mail;
    }

    private function setMail(Mail $mail): void
    {
        $this->mail = $mail;
    }

    public function storeMail(array $data): Mail|false
    {
        try {
            DB::beginTransaction();
            $mail = Mail::query()->create($data);
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return $mail;
    }

    public function updateMail(array $data): Mail
    {
        $mail = $this->getMail();
        try {
            DB::beginTransaction();
            $mail->update($data);
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return $mail;
        }
        return $mail;
    }

    public function deleteMail(): bool
    {
        $mail = $this->getMail();
        try {
            DB::beginTransaction();
            $mail->delete();
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return true;
    }
}
