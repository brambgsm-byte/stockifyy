<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockTransaction extends Model
{
    use HasFactory;

    /*
     * Status transaksi sesuai sample database Stockify.
     */
    public const STATUS_PENDING = 'pending';
    public const STATUS_RECEIVED = 'diterima';
    public const STATUS_REJECTED = 'ditolak';
    public const STATUS_DISPATCHED = 'dikeluarkan';

    /**
     * Status yang sudah memengaruhi stok produk.
     */
    public const COMPLETED_STATUSES = [
        self::STATUS_RECEIVED,
        self::STATUS_DISPATCHED,
    ];

    protected $fillable = [
        'product_id',
        'supplier_id',
        'type',
        'quantity',
        'transaction_date',
        'description',
        'user_id',
        'status',
    ];

    protected $casts = [
        'transaction_date' => 'date',
        'quantity' => 'integer',
    ];

    /**
     * Transaksi ini terkait dengan produk.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Supplier asal barang masuk.
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Transaksi ini dilakukan oleh user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Hanya transaksi yang sudah memengaruhi stok.
     */
    public function scopeCompleted(Builder $query): Builder
    {
        return $query->whereIn('status', self::COMPLETED_STATUSES);
    }

    /**
     * Label status untuk ditampilkan.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_RECEIVED => 'Diterima',
            self::STATUS_REJECTED => 'Ditolak',
            self::STATUS_DISPATCHED => 'Dikeluarkan',
            default => 'Pending',
        };
    }
}
