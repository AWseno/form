<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use App\Models\User;
use App\Models\Form;

class QuestionImageUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_upload_image_to_question()
    {
        Storage::fake('public');
        
        $user = User::factory()->create();
        $this->actingAs($user);

        $form = Form::create([
            'user_id' => $user->id,
            'title' => 'Test Form',
        ]);

        $section = $form->sections()->create(['title' => 'Section 1']);
        $question = $section->questions()->create([
            'question_text' => 'Test Question',
            'type' => 'short_answer',
        ]);

        $file = UploadedFile::fake()->image('question.jpg');

        $response = $this->put(route('questions.update', $question), [
            'question_text' => 'Updated Question',
            'type' => 'short_answer',
            'required' => false,
            'image' => $file,
        ]);

        $response->assertRedirect();
        
        $question->refresh();
        
        $this->assertNotNull($question->image_path);
        Storage::disk('public')->assertExists($question->image_path);
    }

    public function test_old_image_deleted_when_new_uploaded()
    {
        Storage::fake('public');
        
        $user = User::factory()->create();
        $this->actingAs($user);

        $form = Form::create([
            'user_id' => $user->id,
            'title' => 'Test Form',
        ]);

        $section = $form->sections()->create(['title' => 'Section 1']);
        
        // Create question with initial image
        $oldFile = UploadedFile::fake()->image('old.jpg');
        $oldPath = $oldFile->store('question-images', 'public');
        
        $question = $section->questions()->create([
            'question_text' => 'Test Question',
            'type' => 'short_answer',
            'image_path' => $oldPath,
        ]);

        // Upload new image
        $newFile = UploadedFile::fake()->image('new.jpg');

        $this->put(route('questions.update', $question), [
            'question_text' => 'Updated Question',
            'type' => 'short_answer',
            'required' => false,
            'image' => $newFile,
        ]);

        $question->refresh();
        
        // Old image should be deleted
        Storage::disk('public')->assertMissing($oldPath);
        // New image should exist
        Storage::disk('public')->assertExists($question->image_path);
    }
}
