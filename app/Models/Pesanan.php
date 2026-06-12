<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'user_id', 'tanggal_pesan', 'total_harga',
    'metode_pembayaran', 'status_pesanan', 'catatan'
])]
class Pesanan extends Model
{
    use HasFactory;

    protected $table = 'pesanan';

    protected function casts(): array
    {
        return [
            'tanggal_pesan' => 'datetime',
            'total_harga' => 'decimal:2',
        ];
    }

    /**
     * Human-readable status labels.
     */
    public const STATUS_LABELS = [
        'menunggu_pembayaran' => 'Menunggu Pembayaran',
        'menunggu_validasi' => 'Menunggu Validasi',
        'menunggu_diambil' => 'Menunggu Diambil/Dikirim',
        'diproses' => 'Diproses',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    /**
     * Get the status label.
     */
    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status_pesanan] ?? $this->status_pesanan;
    }

    /**
     * Get formatted total price.
     */
    public function getTotalHargaFormattedAttribute(): string
    {
        return 'Rp ' . number_format($this->total_harga, 0, ',', '.');
    }

    /**
     * Get the user that owns this order.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the order details.
     */
    public function detailPesanan(): HasMany
    {
        return $this->hasMany(DetailPesanan::class);
    }

    /**
     * Get the kambing through detail_pesanan.
     */
    public function kambing(): BelongsToMany
    {
        return $this->belongsToMany(Kambing::class, 'detail_pesanan')
            ->withPivot('harga_satuan')
            ->withTimestamps();
    }

    /**
     * Get the transfer payment record.
     */
    public function pembayaranTransfer(): HasOne
    {
        return $this->hasOne(PembayaranTransfer::class);
    }
}
