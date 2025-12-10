<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;
use App\Models\User;
use App\Models\Form;
use App\Notifications\NewSubmission;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_notification_sent_when_enabled()
    {
        Notification::fake();

        $user = User::factory()->create();
        $form = Form::create([
            'user_id' => $user->id,
            'title' => 'Notify Form',
            'published' => true,
            'email_notifications' => true,
        ]);
        
        $this->post(route('forms.public.submit', $form));

        Notification::assertSentTo(
            [$user], NewSubmission::class
        );
    }

    public function test_notification_not_sent_when_disabled()
    {
        Notification::fake();

        $user = User::factory()->create();
        $form = Form::create([
            'user_id' => $user->id,
            'title' => 'Silent Form',
            'published' => true,
            'email_notifications' => false,
        ]);
        
        $this->post(route('forms.public.submit', $form));

        Notification::assertNotSentTo(
            [$user], NewSubmission::class
        );
    }
}
