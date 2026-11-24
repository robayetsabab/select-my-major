<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CareerOpportunity extends Model
{
    protected $fillable = [
        'subfield_id',
        'job_title',
        'company',
        'description',
        'required_skills',
        'job_type',
        'experience_level',
        'salary_range',
        'location',
        'application_url',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function subfield(): BelongsTo
    {
        return $this->belongsTo(Subfield::class);
    }
}