<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Form;
use App\Models\Response;
use Illuminate\Support\Facades\DB;
use App\Notifications\NewSubmission;

class PublicFormController extends Controller
{
    public function show(Request $request, Form $form)
    {
        if (!$form->published) {
            abort(404);
        }

        if ($form->valid_from && now()->lt($form->valid_from)) {
            abort(404);
        }

        if ($form->valid_until && now()->gt($form->valid_until)) {
             return view('forms.public.expired', compact('form')); 
        }

        $invitation = null;
        if ($request->has('code')) {
            $invitation = $form->invitations()->where('code', $request->code)->first();
            
            // Simple validation: check if exists and active
            if (!$invitation || !$invitation->active) {
                 abort(403, 'Invalid invitation code.');
            }

            // Check limits
            if ($invitation->max_attempts > 0 && $invitation->attempts_used >= $invitation->max_attempts) {
                 abort(403, 'This invitation has already been used.');
            }
        }

        $form->load(['sections.questions.options']);

        return view('forms.public.show', compact('form', 'invitation'));
    }

    public function submit(Request $request, Form $form)
    {
        if (!$form->published) {
            abort(404);
        }
        
        if ($form->valid_until && now()->gt($form->valid_until)) {
            return back()->with('error', 'Form is no longer accepting responses.');
        }

        $invitation = null;
        if ($request->filled('invitation_code')) {
             $invitation = $form->invitations()->where('code', $request->invitation_code)->first();
             
             if (!$invitation || !$invitation->active) {
                return back()->with('error', 'Invalid invitation code.');
             }
             
             if ($invitation->max_attempts > 0 && $invitation->attempts_used >= $invitation->max_attempts) {
                return back()->with('error', 'Invitation usage limit reached.');
             }
        }

        // Validation
        $rules = [];
        // questions() is a hasManyThrough relationship
        foreach ($form->questions as $question) {
            if ($question->required) {
                $rules['q_' . $question->id] = 'required';
            }
        }
        
        $request->validate($rules);

        DB::transaction(function () use ($form, $request, $invitation) {
            $response = $form->responses()->create([
                'submitter_ip' => $request->ip(),
                'invitation_id' => $invitation ? $invitation->id : null,
                'submitter_email' => $invitation ? $invitation->email : null, // Auto-fill email if from invitation
            ]);
            
            if ($invitation) {
                $invitation->increment('attempts_used');
            }

            foreach ($request->all() as $key => $value) {
                if (str_starts_with($key, 'q_')) {
                    $questionId = substr($key, 2);
                    // Ensure the question belongs to the form (security check could be added here)
                    
                    $response->answers()->create([
                         'question_id' => $questionId,
                         'value' => is_array($value) ? json_encode($value) : $value,
                    ]);
                }
            }
            
            // Notify form owner
            if ($form->email_notifications) {
                $form->user->notify(new NewSubmission($form, $response));
            }
        });

        return redirect()->route('forms.public.show', $form)->with('success', 'Form submitted successfully!');
    }
}
