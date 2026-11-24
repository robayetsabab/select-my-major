<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentQuestion extends Model
{
    protected $fillable = [
        'user_id',
        'subfield_id',
        'name',
        'email',
        'subject',
        'question',
        'answer',
        'is_answered',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_answered' => 'boolean',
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
