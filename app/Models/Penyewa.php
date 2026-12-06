<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penyewa extends Model
{
    protected $table = 'penyewa';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'nama',
        'no_telepon',
        'alamat',
        'identitas',
    ];

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'penyewa_id')
            ->orderByDesc('tanggal_sewa')
            ->orderByDesc('id');
    }

    public function getWhatsappNumberAttribute(): string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->no_telepon);
        if ($digits === '' || $digits === null) {
            return '';
        }
        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        return $digits;
    }
}
