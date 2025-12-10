<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Form;
use App\Models\FormSection;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class FormSectionController extends Controller
{
    use AuthorizesRequests;
    public function store(Request $request, Form $form)
    {
        if (auth()->id() !== $form->user_id) {
            abort(403);
        }
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $form->sections()->create($validated);
        
        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(FormSection $formSection)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FormSection $formSection)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FormSection $formSection)
    {
        if (auth()->id() !== $formSection->form->user_id) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $formSection->update($validated);

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FormSection $formSection)
    {
        if (auth()->id() !== $formSection->form->user_id) {
            abort(403);
        }
        $formSection->delete();
        return back();
    }
}
