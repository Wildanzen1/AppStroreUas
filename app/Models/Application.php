<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Application extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'developer',
        'version',
        'platform',
        'short_description',
        'description',
        'whats_new',
        'features',
        'downloads',
        'screenshots',
        'homepage',
        'source',
        'cover_image',
        'status',
        'downloads_count',
    ];

    protected function casts(): array
    {
        return [
            'downloads_count' => 'integer',
            'features' => 'array',
            'downloads' => 'array',
            'screenshots' => 'array',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}