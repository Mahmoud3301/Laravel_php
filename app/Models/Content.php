<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Content extends Model
{
    protected $fillable = [
        'name',
        'name_ar',
        'description',
        'description_ar',
        'language_id',
        'translated_id',
        'image',
    ];

    public function language()
    {
        return $this->belongsTo(Language::class);
    }

    public function language_parent()
    {
        return $this->belongsTo(Language::class, 'language_id');
    }

    public function translations()
    {
        return $this->hasMany(Content::class, 'translated_id');
    }

    public function originalContent()
    {
        return $this->belongsTo(Content::class, 'translated_id');
    }
}