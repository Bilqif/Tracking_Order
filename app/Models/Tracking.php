<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tracking extends Model
{
    protected $fillable = [
        'client_id',
        'nama_client',
        'nama_barang',
        'tanggal_pemesanan',
        'jumlah',
        'status',
        'received_note',
        'received_photos',
        'received_submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'received_photos' => 'array',
            'received_submitted_at' => 'datetime',
        ];
    }

    public function hasReceiptDocumentation(): bool
    {
        return $this->received_submitted_at !== null
            || filled($this->received_note)
            || (is_array($this->received_photos) && count($this->received_photos) > 0);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
}
