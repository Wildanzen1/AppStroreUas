<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApplicationFile extends Model
{
    protected $fillable = [
        'application_id',
        'file_name',
        'file_path',
        'file_size',
        'version',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }
}