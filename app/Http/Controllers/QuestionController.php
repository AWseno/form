<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Models\FormSection;
use App\Models\Question;

class QuestionController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function store(Request $request, FormSection $formSection)
    {
        if (auth()->id() !== $formSection->form->user_id) {
            abort(403);
        }

        $validated = $request->validate([
            'question_text' => 'required|string',
            'type' => 'required|in:short_answer,paragraph,multiple_choice,checkbox,dropdown',
            'required' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('question-images', 'public');
            $validated['image_path'] = $path;
        }
        
        unset($validated['image']); // Remove image from validated data
        $question = $formSection->questions()->create($validated);

        // If options are needed (though UI might sending them separately, initial creation is usually just the question base)
        // For MVP, if type needs options, we might add default one or handle via separate endpoint as per plan.
        // But let's check if request has options array for convenience
        if ($request->has('options') && is_array($request->options)) {
             foreach ($request->options as $index => $optionValue) {
                 if (!empty($optionValue)) {
                     $question->options()->create([
                         'value' => $optionValue,
                         'order' => $index,
                     ]);
                 }
             }
        }

        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Question $question)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Question $question)
    {
        if (auth()->id() !== $question->section->form->user_id) {
            abort(403);
        }
        return view('forms.questions.edit', compact('question'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Question $question)
    {
        if (auth()->id() !== $question->section->form->user_id) {
            abort(403);
        }

        $validated = $request->validate([
            'question_text' => 'required|string',
            'type' => 'required|in:short_answer,paragraph,multiple_choice,checkbox,dropdown',
            'required' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($question->image_path) {
                \Storage::disk('public')->delete($question->image_path);
            }
            $path = $request->file('image')->store('question-images', 'public');
            $validated['image_path'] = $path;
        }
        
        unset($validated['image']); // Remove image from validated data
        $question->update($validated);

        if ($request->has('options') && is_array($request->options)) {
            // Simple sync strategy: delete all and recreate, or update existing by ID if provided.
            // For MVP simplicity, let's delete and recreate to ensure order and content match exactly.
            // A more robust way would be to diff, but that requires tracking IDs in frontend.
            
            $question->options()->delete();
            
            foreach ($request->options as $index => $optionValue) {
                 if (!empty($optionValue)) {
                     $question->options()->create([
                         'value' => $optionValue,
                         'order' => $index,
                     ]);
                 }
             }
        }

        return redirect()->route('forms.show', $question->section->form)->with('status', 'Question updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Question $question)
    {
        if (auth()->id() !== $question->section->form->user_id) {
            abort(403);
        }
        $question->delete();
        return back();
    }
}
