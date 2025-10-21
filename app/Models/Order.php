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
        // Al actualizar (cambio de estado a Facturado) generar factura si aplica
        static::updated(function ($order) {
            $order->generateInvoice();
        });

        // Al crear: si se crea ya en estado Facturado intentar generar factura.
        // Nota: en este momento puede que aún no se hayan adjuntado productos (si se hace después). En ese caso la factura saldrá con subtotal 0.
        // Si se requiere que la factura siempre refleje productos, mover la generación sólo al updated o generar después de sincronizar pivot.
        static::created(function ($order) {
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
        // IVA temporalmente fijado en 0% (requerimiento actual). Mantener lógica preparada para reintroducir tasa.
        if ($this->status === 'Facturado' && !$this->invoice) {
            $subtotal = 0;
            foreach ($this->products as $product) {
                $baseTotal = $product->pivot->total;
                $variantExtra = 0;
                // Verifica si hay variantes asociadas al producto durante la creacion de la orden
                if ($product->variants->isNotEmpty()) {
                    $variants = $product->variants->pluck('price_modifier')->toArray();
                    foreach ($variants as $priceModifier) {
                        $variantExtra += $priceModifier * $product->pivot->quantity;
                    }
                }
                $subtotal += (float) $baseTotal +  (float) $variantExtra;
            }
            $subtotalCents = intval(round($subtotal * 100));
            $ivaCents = 0; // 0% IVA
            $totalCents = $subtotalCents + $ivaCents; // igual al subtotal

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
