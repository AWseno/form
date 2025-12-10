<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Form;

class DataExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_export_csv()
    {
        // $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $this->actingAs($user);
        
        $form = Form::create([
            'user_id' => $user->id,
            'title' => 'Export Form',
        ]);
        
        $section = $form->sections()->create(['title' => 'S1']);
        $question = $section->questions()->create([
            'question_text' => 'Q1',
            'type' => 'short_answer',
            'required' => false
        ]);

        $response = $form->responses()->create([]);
        $response->answers()->create([
            'question_id' => $question->id,
            'value' => 'Answer 1'
        ]);

        // Check export
        $res = $this->get(route('forms.export', $form));
        $res->assertStatus(200);

        $content = $res->streamedContent();
        
        $this->assertStringContainsString('Submission Date', $content);
        $this->assertStringContainsString('Q1', $content);
        $this->assertStringContainsString('Answer 1', $content);
    }
}
