<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstockItem extends Model
{
    protected $table = 'estock_items';

    protected $fillable = [
        'code',
        'name',
        'category',
        'description',
        'image',
        'unit',
        'unit_cost',
        'stock',
        'expiry_date',
        'is_published',
    ];

    protected $casts = [
        'stock' => 'integer',
        'unit_cost' => 'float',
        'is_published' => 'boolean',
    ];

    protected $appends = ['is_expired'];

    public function getIsExpiredAttribute(): bool
    {
        if (empty($this->expiry_date)) {
            return false;
        }
        return now()->startOfDay()->gt(\Carbon\Carbon::parse($this->expiry_date)->startOfDay());
    }

    public function logs(): HasMany
    {
        return $this->hasMany(EstockStockLog::class, 'item_id');
    }
}
