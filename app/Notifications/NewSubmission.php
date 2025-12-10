<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Form;
use App\Models\Response;

class NewSubmission extends Notification implements ShouldQueue
{
    use Queueable;

    public $form;
    public $response;

    /**
     * Create a new notification instance.
     */
    public function __construct(Form $form, Response $response)
    {
        $this->form = $form;
        $this->response = $response;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('New Submission for: ' . $this->form->title)
                    ->line('You have received a new response for your form.')
                    ->action('View Results', route('forms.results', $this->form))
                    ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
