<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use App\Models\Upload;

class Product extends Model
{
    use SoftDeletes, HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
        'type',
        'discount_type',
        'discount_value',
        'currency'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'decimal:2',
        'discount_value' => 'decimal:2',
    ];

    /**
     * The orders that belong to the Product
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function orders(): BelongsToMany
    {
        return $this->belongsToMany(Order::class, 'order_product')
            ->withPivot('price', 'quantity', 'total')
            ->withTimestamps();
    }

    /**
     * The variants that belong to the Product
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function variants(): BelongsToMany
    {
        return $this->belongsToMany(Variant::class, 'products_variants')
            ->withTimestamps();
    }

    /**
     * Get all of the uploads for the Product
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany
     */
    public function uploads(): MorphMany
    {
        return $this->morphMany(Upload::class, 'uploadable');
    }

    /**
     * Sync uploads by IDs to this product (polymorphic relation).
     * Passing an empty array detaches all current uploads.
     *
     * @param array<int> $fileIds
     */
    public function syncUploads(array $fileIds): void
    {
        DB::transaction(function () use ($fileIds) {
            // Detach current uploads not in the list (or all if empty)
            $this->uploads()
                ->when(count($fileIds) > 0, fn($q) => $q->whereNotIn('id', $fileIds))
                ->update([
                    'uploadable_id' => null,
                    'uploadable_type' => null,
                ]);

            // Attach provided uploads to this product
            if (!empty($fileIds)) {
                Upload::whereIn('id', $fileIds)->update([
                    'uploadable_id' => $this->id,
                    'uploadable_type' => self::class,
                ]);
            }
        });
    }

    /**
     * Scope para filtrar productos por nombre, precio o tipo.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string|null $search
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeFilter($query, $search)
    {
        if (!$search) return $query;

        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%$search%")
                ->orWhere('price', 'like', "%$search%")
                ->orWhere('type', 'like', "%$search%");
        });
    }
}
