<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DetailTransaksi extends Model
{
    protected $table = 'detail_transaksi';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'transaksi_id',
        'barang_id',
        'harga_sewa',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'harga_sewa' => 'integer',
        ];
    }

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_id');
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function detailPengembalian(): HasOne
    {
        return $this->hasOne(DetailPengembalian::class, 'detail_transaksi_id');
    }

    public function isReturned(): bool
    {
        return $this->detailPengembalian !== null;
    }
}
