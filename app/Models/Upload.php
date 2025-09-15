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
     * Get the parent uploadable model 
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphTo
     */
    public function uploadable(): MorphTo
    {
        return $this->morphTo();
    }
}
