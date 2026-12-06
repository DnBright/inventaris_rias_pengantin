<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaksi extends Model
{
    public const STATUS_AKTIF = 'aktif';
    public const STATUS_SEBAGIAN_KEMBALI = 'sebagian_kembali';
    public const STATUS_SELESAI = 'selesai';

    protected $table = 'transaksi';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'penyewa_id',
        'no_transaksi',
        'tanggal_sewa',
        'tanggal_jatuh_tempo',
        'status',
        'catatan',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_sewa' => 'date',
            'tanggal_jatuh_tempo' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function penyewa(): BelongsTo
    {
        return $this->belongsTo(Penyewa::class, 'penyewa_id');
    }

    public function detailTransaksi(): HasMany
    {
        return $this->hasMany(DetailTransaksi::class, 'transaksi_id');
    }

    public function pengembalian(): HasMany
    {
        return $this->hasMany(Pengembalian::class, 'transaksi_id')
            ->orderByDesc('tanggal_pemeriksaan')
            ->orderByDesc('id');
    }

    public function isActive(): bool
    {
        return $this->status !== self::STATUS_SELESAI;
    }

    public function isOverdue(): bool
    {
        if (! $this->isActive() || $this->tanggal_jatuh_tempo === null) {
            return false;
        }

        return $this->tanggal_jatuh_tempo->lt(today());
    }

    public function getOverdueDaysAttribute(): int
    {
        if (! $this->isOverdue()) {
            return 0;
        }

        return (int) $this->tanggal_jatuh_tempo->diffInDays(today());
    }

    public function getTotalHargaSewaAttribute(): int
    {
        return (int) $this->detailTransaksi->sum('harga_sewa');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_AKTIF => 'Aktif Disewa',
            self::STATUS_SEBAGIAN_KEMBALI => 'Sebagian Kembali',
            self::STATUS_SELESAI => 'Selesai',
            default => ucfirst($this->status),
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        if ($this->isOverdue()) {
            return 'bg-danger text-white';
        }

        return match ($this->status) {
            self::STATUS_AKTIF => 'bg-primary-subtle text-primary border border-primary-subtle',
            self::STATUS_SEBAGIAN_KEMBALI => 'bg-info-subtle text-info-emphasis border border-info-subtle',
            self::STATUS_SELESAI => 'bg-success-subtle text-success border border-success-subtle',
            default => 'bg-secondary-subtle text-secondary',
        };
    }
}
