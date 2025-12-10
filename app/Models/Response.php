<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Response extends Model
{
    protected $fillable = ['form_id', 'invitation_id', 'submitter_email', 'submitter_ip'];

    public function form()
    {
        return $this->belongsTo(Form::class);
    }

    public function invitation()
    {
        return $this->belongsTo(Invitation::class);
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }
    //
}
