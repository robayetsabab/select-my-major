<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SeniorExperience extends Model
{
    protected $fillable = [
        'user_id',
        'subfield_id',
        'name',
        'email',
        'designation',
        'company',
        'experience_level',
        'title',
        'description',
        'advice',
        'is_approved',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_approved' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function subfield(): BelongsTo
    {
        return $this->belongsTo(Subfield::class);
    }
}
