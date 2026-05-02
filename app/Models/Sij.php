<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sij extends Model
{
    protected $table = 'sijs';

    protected $fillable = [
        'nama',
        'nrp',
        'jabatan',
        'tujuan',
        'tanggal_berangkat',
        'tanggal_kembali',
        'keperluan',
        'nomor_sij',
        'status',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_berangkat' => 'date',
            'tanggal_kembali' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isDisetujui(): bool
    {
        return $this->status === 'disetujui';
    }
}
