<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Form;
use App\Models\FormSection;
use App\Models\Question;

class FormBuilderTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_update_section()
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $form = Form::create(['user_id' => $user->id, 'title' => 'Test Form']);
        $section = $form->sections()->create(['title' => 'Old Title']);

        $response = $this->put(route('sections.update', $section), [
            'title' => 'New Title',
            'description' => 'Updated desc',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('form_sections', [
            'id' => $section->id,
            'title' => 'New Title',
        ]);
    }

    public function test_can_create_question_with_options()
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $form = Form::create(['user_id' => $user->id, 'title' => 'Test Form']);
        $section = $form->sections()->create(['title' => 'Section 1']);

        $response = $this->post(route('questions.store', $section), [
            'question_text' => 'Choose one',
            'type' => 'multiple_choice',
            'required' => true,
            'options' => ['Option A', 'Option B'],
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('question_options', ['value' => 'Option A']);
        $this->assertDatabaseHas('question_options', ['value' => 'Option B']);
    }

    public function test_can_update_question_and_sync_options()
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $form = Form::create(['user_id' => $user->id, 'title' => 'Test Form']);
        $section = $form->sections()->create(['title' => 'Section 1']);
        $question = $section->questions()->create([
            'question_text' => 'Old Question',
            'type' => 'multiple_choice',
            'required' => false,
        ]);
        $question->options()->create(['value' => 'Old Option', 'order' => 0]);

        $response = $this->put(route('questions.update', $question), [
            'question_text' => 'New Question',
            'type' => 'multiple_choice',
            'required' => true,
            'options' => ['New Option 1', 'New Option 2'],
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('questions', ['id' => $question->id, 'question_text' => 'New Question']);
        $this->assertDatabaseMissing('question_options', ['value' => 'Old Option']);
        $this->assertDatabaseHas('question_options', ['value' => 'New Option 1']);
    }
}
