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
        'logo',
        'homepage',
        'source',
        'cover_image',
        'file_path',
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

    public function files(): HasMany
    {
        return $this->hasMany(ApplicationFile::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}