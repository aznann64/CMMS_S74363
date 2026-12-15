<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SpareItem extends Model
{
    protected $fillable = [
        'part_code',
        'name',
        'unit',
        'quantity_in_stock',
        'minimum_stock',
        'asset_id',
    ];

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }
}
