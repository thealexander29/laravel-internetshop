<?php

namespace App\Services\Mail;

use App\Mail\Mail\SendMail;
use App\Models\Mail;
use App\Models\Subscription;
use App\Models\SubscriptionType;
use App\Services\BaseService;
use App\Services\Traits\WithErrors;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class MailService extends BaseService implements MailServiceInterface
{
    use WithErrors;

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
            if (empty($mail)) {
                throw new Exception('Не удалось выполнить store');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return $mail;
    }

    public function updateMail(array $data): bool
    {
        $mail = $this->getMail();
        if ($this->isValidData() === false) {
            return false;
        }
        try {
            DB::beginTransaction();
            if ($mail->update($data) === false) {
                throw new Exception('Не удалось выполнить update');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return true;
    }

    public function isValidData(): bool
    {
        if ($this->canEdit() === false) {
            $this->addError('send_at', 'Рассылка уже отправлена');
            return false;
        }
        return true;
    }

    public function deleteMail(): bool
    {
        $mail = $this->getMail();
        try {
            DB::beginTransaction();
            if ($mail->delete() === false) {
                throw new Exception('Не удалось выполнить delete');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return true;
    }

    public function sendMails(): bool
    {
        $mails = $this->getUnsentMails();
        foreach ($mails as $mail) {
            $subscriptionType = $mail->subscriptionType;
            $subscriptions = $subscriptionType?->subscriptions;
            if (empty($subscriptions)) {
                continue;
            }
            foreach ($subscriptions as $subscription) {
                $this->sendMail($mail, $subscription, $subscriptionType);
                sleep(1);
            }
            $this->setSentMail($mail);
        }
        return true;
    }

    private function getUnsentMails(): Collection
    {
        return Mail::query()
            ->whereNull('sent_at')
            ->whereDate('send_at', '<=', date('Y-m-d H:i:s'))
            ->get();
    }

    private function sendMail(Mail $mail, Subscription $subscription, SubscriptionType $subscriptionType): bool
    {
        $email = $subscription->email;
        if (empty($email)) {
            return false;
        }
        $sendMail = new SendMail($mail, $subscription, $subscriptionType);
        \Illuminate\Support\Facades\Mail::to($email)->send($sendMail);
        return true;
    }

    private function setSentMail(Mail $mail): bool
    {
        return $mail->update(['sent_at' => date('Y-m-d H:i:s')]);
    }

    public function canEdit(): bool
    {
        $mail = $this->getMail();
        return $mail !== null && $mail->sent_at === null;
    }
}
