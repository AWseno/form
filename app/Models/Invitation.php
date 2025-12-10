<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invitation extends Model
{
    protected $fillable = ['form_id', 'email', 'code', 'max_attempts', 'attempts_used', 'active'];

    protected $casts = [
        'active' => 'boolean',
    ];

    public function form()
    {
        return $this->belongsTo(Form::class);
    }
}
