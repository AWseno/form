<?php

namespace App\Http\Controllers;

use App\Mail\FormInvitationMail;
use App\Models\Invitation;
use App\Models\Form;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class InvitationController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function store(Request $request, Form $form)
    {
        if (auth()->id() !== $form->user_id) {
            abort(403);
        }
        
        $validated = $request->validate([
            'emails' => 'required|string', // comma separated or one per line, simplistic for now
        ]);

        $emails = array_map('trim', explode(',', $validated['emails']));
        
        foreach ($emails as $email) {
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) continue;

            // Prevent duplicates if needed, or simple create new
            $code = strtoupper(\Str::random(8));
            
            $invitation = $form->invitations()->create([
                'email' => $email,
                'code' => $code,
                'max_attempts' => 1, // Default to 1
            ]);

            // Queue email
             \Mail::to($email)->queue(new FormInvitationMail($form, $invitation));
        }

        return back()->with('status', 'Invitations sent!');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Form $form)
    {
        if (auth()->id() !== $form->user_id) {
            abort(403);
        }
        $form->loadCount('responses');
        $invitations = $form->invitations()->latest()->paginate(20);
        return view('forms.invitations.index', compact('form', 'invitations'));
    }
}
