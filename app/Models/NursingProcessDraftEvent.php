<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NursingProcessDraftEvent extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'draft_id',
        'nurse_id',
        'event_type',
        'revision',
        'changed_sections',
        'previous_hash',
        'event_hash',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'changed_sections' => 'array',
            'created_at' => 'datetime',
        ];
    }
}
