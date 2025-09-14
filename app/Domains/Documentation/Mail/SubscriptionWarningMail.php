<?php

namespace App\Domains\Documentation\Mail;

use App\Domains\User\Models\Developer;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SubscriptionWarningMail extends Mailable
{
    use Queueable, SerializesModels;

    public Developer $developer;

    /**
     * Create a new message instance.
     */
    public function __construct(Developer $developer)
    {
        $this->developer = $developer;
    }

    /**
     * Build the message.
     */
    public function build(): SubscriptionWarningMail
    {
        return $this->subject('Alert: Your subscription is about to expire.')
            ->markdown('emails.subscription-warning');
    }
}
