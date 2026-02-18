<?php

namespace App\Mail\Mail;

use App\Models\Mail;
use App\Models\Subscription;
use App\Models\SubscriptionType;
use App\Services\BaseService;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendMail extends Mailable
{
    use Queueable, SerializesModels;

    public Mail $mail;
    public Subscription $subscription;
    public SubscriptionType $subscriptionType;
    public string $unsubscribeLink;

    /**
     * Create a new message instance.
     */
    public function __construct(Mail $mail, Subscription $subscription, SubscriptionType $subscriptionType)
    {
        $this->mail = $mail;
        $this->subscription = $subscription;
        $this->subscriptionType = $subscriptionType;
        $baseService = new BaseService();
        $unsubscribeUrlTemplate = $baseService->getUnsubscribeUrlTemplate();
        $this->unsubscribeLink = str_replace('{code}', $subscription->code, $unsubscribeUrlTemplate);
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->mail->title,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'mail.mail.send',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
