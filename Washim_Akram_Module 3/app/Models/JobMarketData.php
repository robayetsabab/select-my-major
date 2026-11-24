<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobMarketData extends Model
{
    protected $fillable = [
        'subfield_id',
        'industry',
        'job_role',
        'description',
        'demand_level',
        'average_salary',
        'experience_level',
        'location',
        'data_year',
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
