<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'user_id',
        'table_id',
        'status',
        'notes',
    ];

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        static::updated(function ($order) {
            $order->generateInvoice();
        });
    }

    /**
     * Genera la factura si el estado es 'Facturado' y no existe ya una factura.
     *
     * @return void
     */
    private function generateInvoice()
    {
        if ($this->status === 'Facturado' && !$this->invoice) {
            $subtotal = $this->products->sum(function ($product) {
                return $product->pivot->total;
            });
            // Multiplica por 100 para guardar en centavos
            $subtotalCents = intval(round($subtotal * 100));
            $ivaCents = intval(round($subtotalCents * 0.15));
            $totalCents = $subtotalCents + $ivaCents;

            $this->invoice()->create([
                'subtotal' => $subtotalCents,
                'iva' => $ivaCents,
                'total' => $totalCents,
                'payment_method' => null,
            ]);
        }
    }

    /**
     * Get the user that owns the Order
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the invoice associated with the Order
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class);
    }

    /**
     * Get the table that owns the Order
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function table(): BelongsTo
    {
        return $this->belongsTo(Table::class);
    }

    /**
     * The products that belong to the Order
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'order_product')
            ->withPivot('price', 'quantity', 'total')
            ->withTimestamps();
    }
}
