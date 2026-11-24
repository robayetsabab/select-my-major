<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Roadmap extends Model
{
    protected $fillable = [
        'subfield_id',
        'title',
        'description',
        'sequence',
        'duration',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sequence' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function subfield(): BelongsTo
    {
        return $this->belongsTo(Subfield::class);
    }
}
