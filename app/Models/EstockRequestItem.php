<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EstockRequestItem extends Model
{
    protected $table = 'estock_request_items';

    protected $fillable = [
        'request_id',
        'item_id',
        'item_name',
        'unit',
        'qty',
        'unit_cost',
        'return_date',
        'return_status',
        'return_signer_name',
        'return_note',
        'return_signature',
        'returned_at',
    ];

    protected $casts = [
        'qty' => 'integer',
        'unit_cost' => 'float',
        'returned_at' => 'datetime',
    ];

    public function request(): BelongsTo
    {
        return $this->belongsTo(EstockRequest::class, 'request_id');
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(EstockItem::class, 'item_id');
    }
}
