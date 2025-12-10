<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;
use App\Models\User;
use App\Models\Form;
use App\Mail\FormInvitationMail;

class InvitationQueueTest extends TestCase
{
    use RefreshDatabase;

    public function test_invitation_emails_are_queued()
    {
        Mail::fake();
        
        $user = User::factory()->create();
        $this->actingAs($user);

        $form = Form::create([
            'user_id' => $user->id,
            'title' => 'Test Form',
        ]);

        $response = $this->post(route('invitations.store', $form), [
            'emails' => 'test@example.com,test2@example.com'
        ]);

        $response->assertRedirect();
        
        // Verify emails were queued (not sent immediately)
        Mail::assertQueued(FormInvitationMail::class, 2);
        
        // Verify invitations were created
        $this->assertCount(2, $form->invitations);
    }
}
