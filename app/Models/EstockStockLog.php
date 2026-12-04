<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EstockStockLog extends Model
{
    protected $table = 'estock_stock_logs';

    protected $fillable = [
        'item_id',
        'item_name',
        'type',
        'qty',
        'unit',
        'balance_after',
        'note',
        'recorded_by',
        'recorded_at',
    ];

    protected $casts = [
        'qty' => 'integer',
        'balance_after' => 'integer',
        'recorded_at' => 'datetime',
    ];

    public function item(): BelongsTo
    {
        return $this->belongsTo(EstockItem::class, 'item_id');
    }
}
