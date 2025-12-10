<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = ['form_section_id', 'type', 'question_text', 'required', 'image_path', 'order'];

    protected $casts = [
        'required' => 'boolean',
    ];

    public function section()
    {
        return $this->belongsTo(FormSection::class, 'form_section_id');
    }

    public function options()
    {
        return $this->hasMany(QuestionOption::class)->orderBy('order');
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }
}
