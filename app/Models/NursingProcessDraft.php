<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NursingProcessDraft extends Model
{
    protected $fillable = [
        'hospital_id',
        'ward_id',
        'patient_id',
        'created_by_nurse_id',
        'updated_by_nurse_id',
        'completed_record_id',
        'status',
        'current_stage',
        'revision',
        'data',
    ];

    protected function casts(): array
    {
        return [
            'data' => 'array',
        ];
    }

    public function updatedByNurse()
    {
        return $this->belongsTo(Nurses::class, 'updated_by_nurse_id');
    }
}
