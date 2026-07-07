<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class StatusProduksi extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'pesanan_id',
        'status_nama',
    ];

/**
     * Relasi: Status produksi dilakukan oleh User tertentu.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi: Status produksi milik satu pesanan.
     */
    public function orderPesanan(): BelongsTo
    {
        // Pastikan 'pesanan_id' sesuai dengan nama kolom di migrasi status_produksis
        return $this->belongsTo(OrderPesanan::class, 'pesanan_id');
    }
}