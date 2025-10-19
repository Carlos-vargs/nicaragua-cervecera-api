<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Upload extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'uploadable_id',
        'uploadable_type',
        'name',
        'type',
        'source',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'url'
    ];

    /**
     * Get the parent uploadable model
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphTo
     */
    public function uploadable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Get the full public URL of the uploaded file.
     *
     * @return string
     */
    public function getUrlAttribute(): string
    {
        // Ensure we generate a proper URL to the public storage disk
        $path = 'storage/' . ltrim($this->source, '/');
        return asset($path);
    }
}
