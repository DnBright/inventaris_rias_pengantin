<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Barang extends Model
{
    public const STATUS_TERSEDIA = 'tersedia';
    public const STATUS_DISEWA = 'disewa';
    public const STATUS_TERLAMBAT = 'terlambat';
    public const STATUS_RUSAK = 'rusak';
    public const STATUS_HILANG = 'hilang';

    public const KONDISI_BAIK = 'baik';
    public const KONDISI_RUSAK = 'rusak';
    public const KONDISI_HILANG = 'hilang';

    protected $table = 'barang';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'kategori_id',
        'kode_barang',
        'nama_barang',
        'qr_code',
        'kondisi',
        'status',
        'harga_sewa',
        'foto',
        'catatan',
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

    /**
     * @return array<string, string>
     */
    public static function statusLabels(): array
    {
        return [
            self::STATUS_TERSEDIA => 'Tersedia',
            self::STATUS_DISEWA => 'Disewa',
            self::STATUS_TERLAMBAT => 'Terlambat',
            self::STATUS_RUSAK => 'Rusak',
            self::STATUS_HILANG => 'Hilang',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function kondisiLabels(): array
    {
        return [
            self::KONDISI_BAIK => 'Baik',
            self::KONDISI_RUSAK => 'Rusak',
            self::KONDISI_HILANG => 'Hilang',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriBarang::class, 'kategori_id');
    }

    public function detailTransaksi(): HasMany
    {
        return $this->hasMany(DetailTransaksi::class, 'barang_id');
    }

    public function activeDetailTransaksi(): HasOne
    {
        return $this->hasOne(DetailTransaksi::class, 'barang_id')
            ->whereDoesntHave('detailPengembalian')
            ->whereHas('transaksi', function ($query): void {
                $query->where('status', '!=', Transaksi::STATUS_SELESAI);
            })
            ->latestOfMany();
    }

    public function riwayat(): HasMany
    {
        return $this->hasMany(RiwayatBarang::class, 'barang_id')
            ->orderByDesc('tanggal')
            ->orderByDesc('id');
    }

    public function isAvailableForRental(): bool
    {
        if ($this->status !== self::STATUS_TERSEDIA) {
            return false;
        }

        return ! $this->hasUnreturnedActiveRental();
    }

    public function hasUnreturnedActiveRental(): bool
    {
        return $this->detailTransaksi()
            ->whereDoesntHave('detailPengembalian')
            ->whereHas('transaksi', function ($query): void {
                $query->where('status', '!=', Transaksi::STATUS_SELESAI);
            })
            ->exists();
    }

    public function getStatusLabelAttribute(): string
    {
        return self::statusLabels()[$this->status] ?? ucfirst($this->status);
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_TERSEDIA => 'bg-success-subtle text-success border border-success-subtle',
            self::STATUS_DISEWA => 'bg-primary-subtle text-primary border border-primary-subtle',
            self::STATUS_TERLAMBAT => 'bg-danger text-white',
            self::STATUS_RUSAK => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
            self::STATUS_HILANG => 'bg-dark text-white',
            default => 'bg-secondary-subtle text-secondary',
        };
    }

    public function getKondisiLabelAttribute(): string
    {
        return self::kondisiLabels()[$this->kondisi] ?? ucfirst($this->kondisi);
    }
}
