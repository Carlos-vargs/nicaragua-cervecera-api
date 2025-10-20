<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invoice extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'subtotal',
        'iva',
        'total',
        'payment_method',
        'order_id',
        'currency',
        'amount_received',
        'change',
    ];


    /**
     * Get the order that owns the Invoice
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Scope para filtrar facturas por parámetros de query.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param array $filters
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeFilter($query, array $filters)
    {
        if (isset($filters['order_id'])) {
            $query->where('order_id', $filters['order_id']);
        }
        if (isset($filters['payment_method'])) {
            $query->where('payment_method', $filters['payment_method']);
        }
        if (isset($filters['currency'])) {
            $query->where('currency', $filters['currency']);
        }
        if (isset($filters['total'])) {
            $query->where('total', $filters['total']);
        }
        if (isset($filters['amount_received'])) {
            $query->where('amount_received', $filters['amount_received']);
        }
        if (isset($filters['change'])) {
            $query->where('change', $filters['change']);
        }
        if (isset($filters['created_at'])) {
            $query->whereDate('created_at', $filters['created_at']);
        }
        if (isset($filters['updated_at'])) {
            $query->whereDate('updated_at', $filters['updated_at']);
        }
        return $query;
    }
}
