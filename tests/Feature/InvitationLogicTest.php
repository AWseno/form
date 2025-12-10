<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Form;
use App\Models\Invitation;

class InvitationLogicTest extends TestCase
{
    use RefreshDatabase;

    public function test_invitation_code_is_accepted_and_tracked()
    {
        $user = User::factory()->create();
        $form = Form::create([
            'user_id' => $user->id,
            'title' => 'Invite Form',
            'published' => true,
        ]);
        $invitation = $form->invitations()->create([
            'email' => 'test@example.com',
            'code' => 'TESTCODE',
            'max_attempts' => 1,
        ]);

        $response = $this->get(route('forms.public.show', ['form' => $form->id, 'code' => 'TESTCODE']));
        $response->assertStatus(200);
        $response->assertSee('test@example.com'); // Check if email is shown as confirmation

        // Submit
        $response = $this->post(route('forms.public.submit', $form), [
             'invitation_code' => 'TESTCODE',
        ]);
        
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('responses', [
             'form_id' => $form->id,
             'invitation_id' => $invitation->id,
             'submitter_email' => 'test@example.com',
        ]);
        
        $invitation->refresh();
        $this->assertEquals(1, $invitation->attempts_used);
    }

    public function test_invitation_limit_is_enforced()
    {
        $user = User::factory()->create();
        $form = Form::create([
            'user_id' => $user->id,
            'title' => 'Limit Form',
            'published' => true,
        ]);
        $invitation = $form->invitations()->create([
            'email' => 'test@example.com',
            'code' => 'ONETIME',
            'max_attempts' => 1,
            'attempts_used' => 1,
        ]);

        // Attempt to view
        $response = $this->get(route('forms.public.show', ['form' => $form->id, 'code' => 'ONETIME']));
        $response->assertStatus(403);

        // Attempt to submit directly logic check
        $response = $this->post(route('forms.public.submit', $form), [
             'invitation_code' => 'ONETIME',
        ]);
        $response->assertSessionHas('error');
    }
}
