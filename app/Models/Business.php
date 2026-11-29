<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Business extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'opening_hours' => 'array',
        'social_links' => 'array',
        'extracted_facts' => 'array',
        'missing_or_uncertain_facts' => 'array',
    ];

    public function sources(): HasMany
    {
        return $this->hasMany(BusinessSource::class);
    }

    public function discrepancies(): HasMany
    {
        return $this->hasMany(Discrepancy::class);
    }

    public function website(): HasOne
    {
        return $this->hasOne(Website::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(GenerationLog::class);
    }
}
