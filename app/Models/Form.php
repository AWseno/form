<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Form extends Model
{
    protected $fillable = ['user_id', 'title', 'description', 'valid_from', 'valid_until', 'published', 'email_notifications'];

    protected $casts = [
        'valid_from' => 'datetime',
        'valid_until' => 'datetime',
        'published' => 'boolean',
        'email_notifications' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sections()
    {
        return $this->hasMany(FormSection::class)->orderBy('order');
    }

    public function questions()
    {
        return $this->hasManyThrough(Question::class, FormSection::class);
    }

    public function invitations()
    {
        return $this->hasMany(Invitation::class);
    }

    public function responses()
    {
        return $this->hasMany(Response::class);
    }
}
