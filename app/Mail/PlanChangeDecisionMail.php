<?php

namespace App\Mail;

use App\Models\PlanChangeRequest;
use App\Support\PlanCatalog;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PlanChangeDecisionMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public function __construct(
        public PlanChangeRequest $requestItem,
        public bool $approved
    ) {
    }

    public function envelope(): Envelope
    {
        $subject = $this->approved
            ? 'Your plan change request was approved'
            : 'Your plan change request was rejected';

        return new Envelope(
            subject: $subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.plan-change-decision',
            with: [
                'approved' => $this->approved,
                'fromPlan' => PlanCatalog::details($this->requestItem->current_plan)['label'],
                'toPlan' => PlanCatalog::details($this->requestItem->target_plan)['label'],
                'reference' => $this->requestItem->reference,
                'reason' => $this->requestItem->rejected_reason,
            ],
        );
    }
}
