<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppFeatured extends Model
{
    protected $table = 'app_featured';

    protected $fillable = ['popular', 'updated', 'recent'];

    protected function casts(): array
    {
        return ['popular' => 'array', 'updated' => 'array', 'recent' => 'array'];
    }
}
