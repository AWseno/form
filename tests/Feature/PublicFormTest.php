<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Form;
use App\Models\FormSection;
use App\Models\Question;

class PublicFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_user_can_view_published_form()
    {
        $user = User::factory()->create();
        $form = Form::create([
            'user_id' => $user->id,
            'title' => 'Test Form',
            'published' => true,
        ]);

        $response = $this->get(route('forms.public.show', $form));

        $response->assertStatus(200);
        $response->assertSee('Test Form');
    }

    public function test_public_user_cannot_view_unpublished_form()
    {
        $user = User::factory()->create();
        $form = Form::create([
            'user_id' => $user->id,
            'title' => 'Unpublished Form',
            'published' => false,
        ]);

        $response = $this->get(route('forms.public.show', $form));

        $response->assertStatus(404);
    }

    public function test_public_user_can_submit_form()
    {
        $user = User::factory()->create();
        $form = Form::create([
            'user_id' => $user->id,
            'title' => 'Test Form',
            'published' => true,
        ]);
        
        $section = $form->sections()->create(['order' => 1]);
        $question = $section->questions()->create([
            'question_text' => 'What is your name?',
            'type' => 'short_answer',
            'required' => true,
            'order' => 1,
        ]);

        $response = $this->post(route('forms.public.submit', $form), [
            'q_' . $question->id => 'John Doe',
        ]);

        $response->assertRedirect(route('forms.public.show', $form));
        $this->assertDatabaseHas('responses', [
            'form_id' => $form->id,
        ]);
        $this->assertDatabaseHas('answers', [
            'question_id' => $question->id,
            'value' => 'John Doe',
        ]);
    }
}
