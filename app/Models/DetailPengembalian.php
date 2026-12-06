<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPengembalian extends Model
{
    public const KONDISI_BAIK = 'baik';
    public const KONDISI_RUSAK = 'rusak';
    public const KONDISI_BELUM_DITEMUKAN = 'belum_ditemukan';

    protected $table = 'detail_pengembalian';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'pengembalian_id',
        'detail_transaksi_id',
        'kondisi_kembali',
        'catatan',
    ];

    /**
     * @return array<string, string>
     */
    public static function kondisiLabels(): array
    {
        return [
            self::KONDISI_BAIK => 'Baik',
            self::KONDISI_RUSAK => 'Rusak',
            self::KONDISI_BELUM_DITEMUKAN => 'Belum Ditemukan / Hilang',
        ];
    }

    public function pengembalian(): BelongsTo
    {
        return $this->belongsTo(Pengembalian::class, 'pengembalian_id');
    }

    public function detailTransaksi(): BelongsTo
    {
        return $this->belongsTo(DetailTransaksi::class, 'detail_transaksi_id');
    }

    public function getKondisiLabelAttribute(): string
    {
        return self::kondisiLabels()[$this->kondisi_kembali] ?? ucfirst($this->kondisi_kembali);
    }

    public function getKondisiBadgeClassAttribute(): string
    {
        return match ($this->kondisi_kembali) {
            self::KONDISI_BAIK => 'bg-success-subtle text-success border border-success-subtle',
            self::KONDISI_RUSAK => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
            self::KONDISI_BELUM_DITEMUKAN => 'bg-dark text-white',
            default => 'bg-secondary-subtle text-secondary',
        };
    }
}
