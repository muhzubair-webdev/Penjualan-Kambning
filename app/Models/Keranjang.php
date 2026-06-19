<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'kambing_id'])]
class Keranjang extends Model
{
    protected $table = 'keranjang';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kambing(): BelongsTo
    {
        return $this->belongsTo(Kambing::class);
    }
}
