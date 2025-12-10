<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Form;
use App\Models\Invitation;

class FormInvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $form;
    public $invitation;

    /**
     * Create a new message instance.
     */
    public function __construct(Form $form, Invitation $invitation)
    {
        $this->form = $form;
        $this->invitation = $invitation;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Invitation to complete form: ' . $this->form->title,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.forms.invitation',
            with: [
                'url' => route('forms.public.show', ['form' => $this->form->id, 'code' => $this->invitation->code]),
            ],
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
