<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatBarang extends Model
{
    protected $table = 'riwayat_barang';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'barang_id',
        'user_id',
        'status_sebelumnya',
        'status_baru',
        'tanggal',
        'keterangan',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal' => 'datetime',
        ];
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getStatusSebelumnyaLabelAttribute(): string
    {
        if ($this->status_sebelumnya === null || $this->status_sebelumnya === '') {
            return '-';
        }

        return Barang::statusLabels()[$this->status_sebelumnya] ?? ucfirst($this->status_sebelumnya);
    }

    public function getStatusBaruLabelAttribute(): string
    {
        return Barang::statusLabels()[$this->status_baru] ?? ucfirst($this->status_baru);
    }
}
