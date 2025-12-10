<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Form;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class FormController extends Controller
{
    use \Illuminate\Foundation\Auth\Access\AuthorizesRequests;
    
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $forms = auth()->user()->forms()->withCount('responses')->orderByDesc('created_at')->get();
        return view('forms.index', compact('forms'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('forms.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $form = auth()->user()->forms()->create($validated);

        return redirect()->route('forms.show', $form);
    }

    public function publish(Request $request, Form $form)
    {
        if (auth()->id() !== $form->user_id) {
            abort(403);
        }
        
        $form->update([
            'published' => true,
            'valid_from' => now(),
            'valid_until' => now()->addDays(7),
        ]);
        
        return back()->with('status', 'Form published successfully!');
    }

    public function unpublish(Request $request, Form $form)
    {
        if (auth()->id() !== $form->user_id) {
            abort(403);
        }
        
        $form->update([
            'published' => false,
        ]);
        
        return back()->with('status', 'Form unpublished successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Form $form)
    {
        if (auth()->id() !== $form->user_id) {
            abort(403);
        }
        $form->loadCount('responses');
        $form->load(['sections.questions.options', 'invitations']);
        return view('forms.show', compact('form'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Form $form)
    {
        // Using show as the main builder interface
        return redirect()->route('forms.show', $form);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Form $form)
    {
        $this->authorize('update', $form);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'email_notifications' => 'boolean',
        ]);
        
        // Handle checkbox logic where unchecked sends nothing
        $validated['email_notifications'] = $request->boolean('email_notifications');

        $form->update($validated);

        return back()->with('status', 'Form settings updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Form $form)
    {
        $this->authorize('delete', $form);
        $form->delete();
        return redirect()->route('forms.index')->with('status', 'Form deleted successfully!');
    }

    public function results(Form $form)
    {
        if (auth()->id() !== $form->user_id) {
            abort(403);
        }
        $form->load(['responses.answers.question']);
        return view('forms.results', compact('form'));
    }

    public function duplicate(Form $form)
    {
        if (auth()->id() !== $form->user_id) {
            abort(403);
        }

        $newForm = DB::transaction(function () use ($form) {
            $newForm = $form->replicate(['valid_from', 'valid_until', 'published']);
            $newForm->title = 'Copy of ' . $form->title;
            $newForm->published = false;
            $newForm->save();

            $form->load('sections.questions.options');

            foreach ($form->sections as $section) {
                $newSection = $section->replicate(['form_id']);
                $newSection->form_id = $newForm->id;
                $newSection->save();

                foreach ($section->questions as $question) {
                    $newQuestion = $question->replicate(['form_section_id']);
                    $newQuestion->form_section_id = $newSection->id;
                    $newQuestion->save();

                    foreach ($question->options as $option) {
                        $newOption = $option->replicate(['question_id']);
                        $newOption->question_id = $newQuestion->id;
                        $newOption->save();
                    }
                }
            }
            
            return $newForm;
        });

        return redirect()->route('forms.show', $newForm)->with('status', 'Form duplicated successfully!');
    }

    public function export(Form $form)
    {
        if (auth()->id() !== $form->user_id) {
            abort(403);
        }
        
        $fileName = 'form_results_' . $form->id . '_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $columns = array('Submission Date', 'Submitter Email');
        foreach ($form->questions as $question) {
            $columns[] = $question->question_text;
        }

        $callback = function() use($form, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            $form->load(['responses.answers', 'invitations']);

            foreach ($form->responses as $response) {
                $row = [
                    $response->created_at->format('Y-m-d H:i:s'),
                    $response->submitter_email ?? ($response->invitation ? $response->invitation->email : ''),
                ];

                foreach ($form->questions as $question) {
                    $answer = $response->answers->where('question_id', $question->id)->first();
                    $val = '';
                    if ($answer) {
                         if ($question->type === 'checkbox') {
                             $decoded = json_decode($answer->value, true);
                             $val = is_array($decoded) ? implode(', ', $decoded) : $answer->value;
                         } else {
                             $val = $answer->value;
                         }
                    }
                    $row[] = $val;
                }

                fputcsv($file, $row);
            }

            fclose($file);
        };

        return response()->streamDownload($callback, $fileName, $headers);
    }
}
