<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderPesanan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'no_pesanan',
        'kode_pesanan',
        'cabang',
        'pemesan',
        'qty',
        'jenis_pesanan',
        'status_produksi',
    ];
}
