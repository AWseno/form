<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FormController;
use App\Http\Controllers\FormSectionController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\PublicFormController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/dashboard', function () {
    return redirect()->route('forms.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/f/{form}', [PublicFormController::class, 'show'])->name('forms.public.show');
Route::post('/f/{form}', [PublicFormController::class, 'submit'])->name('forms.public.submit');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/forms/{form}/results', [FormController::class, 'results'])->name('forms.results');
    Route::get('/forms/{form}/export', [FormController::class, 'export'])->name('forms.export');
    Route::post('/forms/{form}/duplicate', [FormController::class, 'duplicate'])->name('forms.duplicate');
    Route::resource('forms', FormController::class);
    
    // API-like routes for builder (or web routes returning JSON/Partial)
    Route::post('/forms/{form}/sections', [FormSectionController::class, 'store'])->name('sections.store');
    Route::put('/sections/{formSection}', [FormSectionController::class, 'update'])->name('sections.update');
    Route::delete('/sections/{formSection}', [FormSectionController::class, 'destroy'])->name('sections.destroy');

    Route::post('/sections/{formSection}/questions', [QuestionController::class, 'store'])->name('questions.store');
    Route::get('/questions/{question}/edit', [QuestionController::class, 'edit'])->name('questions.edit');
    Route::put('/questions/{question}', [QuestionController::class, 'update'])->name('questions.update');
    Route::delete('/questions/{question}', [QuestionController::class, 'destroy'])->name('questions.destroy');
    
    Route::post('/forms/{form}/publish', [FormController::class, 'publish'])->name('forms.publish');
    Route::post('/forms/{form}/unpublish', [FormController::class, 'unpublish'])->name('forms.unpublish');
    Route::get('/forms/{form}/invitations', [InvitationController::class, 'index'])->name('invitations.index');
    Route::post('/forms/{form}/invitations', [InvitationController::class, 'store'])->name('invitations.store');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
