<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstockRequest extends Model
{
    protected $table = 'estock_requests';

    protected $fillable = [
        'code',
        'department',
        'requester_name',
        'needed_date',
        'return_date',
        'return_status',
        'return_signer_name',
        'return_note',
        'return_signature',
        'returned_at',
        'reason',
        'note',
        'is_retroactive',
        'actual_used_date',
        'retroactive_reason',
        'status',
        'approval_step',
        'requester_signature',
        'head_signer_name',
        'head_note',
        'head_signature',
        'head_signed_at',
        'admin_cc_signer_name',
        'admin_cc_note',
        'admin_cc_signature',
        'admin_cc_signed_at',
        'manager_cc_signer_name',
        'manager_cc_note',
        'manager_cc_signature',
        'manager_cc_signed_at',
        'requested_at',
        'approved_at',
        'stock_cut_at',
    ];

    protected $casts = [
        'is_retroactive' => 'boolean',
        'approval_step' => 'integer',
        'requested_at' => 'datetime',
        'head_signed_at' => 'datetime',
        'admin_cc_signed_at' => 'datetime',
        'manager_cc_signed_at' => 'datetime',
        'approved_at' => 'datetime',
        'stock_cut_at' => 'datetime',
        'returned_at' => 'datetime',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(EstockRequestItem::class, 'request_id');
    }
}
