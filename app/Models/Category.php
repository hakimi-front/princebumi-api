<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Category extends Model
{
    protected $fillable = [
        'name',
        'emoji',
        'slug',
    ];

    public function vendors(): BelongsToMany
    {
        return $this->belongsToMany(Vendor::class);
    }
}