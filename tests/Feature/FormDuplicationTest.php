<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Form;

class FormDuplicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_duplicate_form_deep_copy()
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $this->actingAs($user);

        // Create Original Form
        $form = Form::create([
            'user_id' => $user->id,
            'title' => 'Original Form',
            'published' => true,
        ]);

        $section = $form->sections()->create(['title' => 'S1']);
        $question = $section->questions()->create([
            'question_text' => 'Q1',
            'type' => 'radio',
        ]);
        $question->options()->create(['value' => 'Opt1']);

        // Duplicate
        $response = $this->post(route('forms.duplicate', $form));
        
        $newForm = Form::latest('id')->first();
        
        // Assertions
        $response->assertRedirect(route('forms.show', $newForm));
        $this->assertNotEquals($form->id, $newForm->id);
        $this->assertEquals('Copy of Original Form', $newForm->title);
        $this->assertFalse($newForm->published);
        
        // Check Relations
        $this->assertCount(1, $newForm->sections);
        $this->assertEquals('S1', $newForm->sections->first()->title);
        
        $newQuestion = $newForm->sections->first()->questions->first();
        $this->assertEquals('Q1', $newQuestion->question_text);
        
        $this->assertCount(1, $newQuestion->options);
        $this->assertEquals('Opt1', $newQuestion->options->first()->value);
    }
}
