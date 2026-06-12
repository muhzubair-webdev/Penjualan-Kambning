<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['pesanan_id', 'kambing_id', 'harga_satuan'])]
class DetailPesanan extends Model
{
    protected $table = 'detail_pesanan';

    protected function casts(): array
    {
        return [
            'harga_satuan' => 'decimal:2',
        ];
    }

    /**
     * Get the order this detail belongs to.
     */
    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class);
    }

    /**
     * Get the kambing for this detail.
     */
    public function kambing(): BelongsTo
    {
        return $this->belongsTo(Kambing::class);
    }
}
