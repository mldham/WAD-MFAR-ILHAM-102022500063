<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pesanan extends Model
{
    public const STATUS = ['pending', 'proses', 'selesai'];

    // Tulisan untuk pelanggan. Nilai di database tetap pending, proses, selesai.
    public const LABEL_STATUS = [
        'pending' => 'Menunggu dijemput',
        'proses'  => 'Sedang dikerjakan',
        'selesai' => 'Selesai',
    ];

    protected $table = 'data_pesanan';
    protected $primaryKey = 'id_pesanan';
    public $timestamps = false;

    protected $fillable = [
        'id_pelanggan', 'layanan', 'harga', 'no_telepon', 'tanggal_pickup',
        'alamat', 'notes', 'ongkir', 'total_berat', 'total_harga', 'status',
    ];

    protected $casts = [
        'tanggal_pickup' => 'date',
    ];

    // Urutan tahap (0, 1, 2) untuk penanda progres.
    public function getTahapAttribute(): int
    {
        $i = array_search($this->status, self::STATUS, true);

        return $i === false ? 0 : $i;
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }
}
